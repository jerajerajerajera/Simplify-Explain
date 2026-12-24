<div
    wire:init="check"
    class="sx-window"
    x-data="{
        toEnd() { this.$refs.scroll.scrollTop = this.$refs.scroll.scrollHeight },
        answered() {
            const turns = this.$refs.scroll.querySelectorAll('.sx-turn[data-answered]');
            const last = turns[turns.length - 1];
            if (last) this.$refs.scroll.scrollTop += last.getBoundingClientRect().top - this.$refs.scroll.getBoundingClientRect().top;
            const field = this.$root.querySelector('.sx-form textarea');
            if (! field) return;
            field.style.height = '';
            if (window.matchMedia('(hover: hover)').matches) field.focus({ preventScroll: true });
        },
    }"
    x-on:simplify-explain-answered="$nextTick(() => answered())"
>
    {{-- Simplify's header model: title, subtitle, actions right. Only the part below it scrolls. --}}
    <header style="display: flex; gap: 0.75rem; align-items: flex-start;">
        <div style="flex: 1; min-width: 0;">
            <h2 class="fi-modal-heading">{{ $this->heading() }}</h2>
            <p class="fi-modal-description">{{ $this->from() }}</p>
        </div>
        @if ($result !== null)
            <x-filament::icon-button
                icon="tabler-refresh"
                color="gray"
                :label="__('simplify-explain::explain.check_again')"
                :tooltip="__('simplify-explain::explain.check_again')"
                wire:click="check"
                wire:loading.attr="disabled"
            />
        @endif
        {{-- Filament switches a button off during every request. With a target of its own this one keeps working: an answer can take a while. --}}
        <x-filament::icon-button
            wire:target="close"
            :loading-indicator="false"
            icon="tabler-x"
            color="gray"
            :label="__('simplify-explain::explain.close')"
            x-on:click="close()"
        />
    </header>
    <div class="sx-scroll" x-ref="scroll">
    @if ($result === null)
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <x-filament::loading-indicator style="width: 1.25rem; height: 1.25rem;" />
            <span>{{ __('simplify-explain::explain.checking') }}</span>
        </div>
    @elseif (! $result['ok'])
        <x-filament::section icon="tabler-alert-triangle" icon-color="warning" compact>
            {{ $result['error'] }}
        </x-filament::section>
    @else
        <x-filament::section
            :icon="$result['found'] ? 'tabler-alert-circle' : 'tabler-circle-check'"
            :icon-color="$result['found'] ? 'danger' : 'success'"
            :heading="$result['found'] ? __('simplify-explain::explain.found') : __('simplify-explain::explain.fine')"
            compact
        >
            {{ $result['summary'] }}
        </x-filament::section>

        @if ($result['issues'] !== [])
            @unless ($result['found'])
                <div style="font-weight: 500;">{{ __('simplify-explain::explain.noticed') }}</div>
            @endunless
            @foreach ($result['issues'] as $index => $issue)
                <x-filament::section
                    :heading="$issue['title']"
                    collapsible
                    :collapsed="! ($result['found'] && $index === 0)"
                    compact
                    wire:key="issue-{{ $index }}"
                >
                    <p>{{ $issue['cause'] }}</p>
                    @if ($issue['steps'] !== [])
                        <div style="margin-top: 0.75rem; font-weight: 500;">{{ __('simplify-explain::explain.try') }}</div>
                        <ol style="list-style: decimal; padding-left: 1.25rem; margin-top: 0.25rem;">
                            @foreach ($issue['steps'] as $step)
                                <li>{{ $step }}</li>
                            @endforeach
                        </ol>
                    @endif
                </x-filament::section>
            @endforeach
        @endif

        @if ($result['found'] && $this->ticketsReady())
            {{-- Simplify Hosting's tickets: a new ticket with this explanation in it. --}}
            <div>
                <x-filament::button wire:click="openTicket" color="gray" size="sm" icon="tabler-lifebuoy">
                    {{ __('simplify-explain::explain.ticket') }}
                </x-filament::button>
            </div>
        @elseif ($result['found'] && ($support = $this->supportUrl()))
            <div>
                <x-filament::button tag="a" :href="$support" target="_blank" rel="noopener" color="gray" size="sm" icon="tabler-lifebuoy">
                    {{ __('simplify-explain::explain.ticket') }}
                </x-filament::button>
            </div>
        @endif

        @if ($result['model'])
            <div style="font-size: 0.75rem; opacity: 0.7;">
                {{ trans_choice('simplify-explain::explain.checked_by', $result['lines'], ['model' => $result['model'], 'lines' => $result['lines']]) }}
            </div>
        @endif

        <div class="sx-talk" aria-live="polite">
            @foreach ($followUps as $index => $turn)
                <div class="sx-turn" data-answered wire:key="follow-up-{{ $index }}">
                    <p class="sx-question" dir="auto">{{ $turn['question'] }}</p>
                    <div class="sx-answer" dir="auto">
                        <p>{{ $turn['answer'] }}</p>
                        @if ($turn['steps'] !== [])
                            <ol>
                                @foreach ($turn['steps'] as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ol>
                        @endif
                    </div>
                </div>
            @endforeach
            <div class="sx-turn" wire:key="follow-up-wait" wire:loading.flex wire:target="ask">
                <p class="sx-question" dir="auto" x-text="$wire.question"></p>
                <div class="sx-wait">
                    <x-filament::loading-indicator style="width: 1.25rem; height: 1.25rem;" />
                    <span>{{ __('simplify-explain::explain.follow_wait') }}</span>
                </div>
            </div>
        </div>
    @endif
    </div>
    @if ($talk !== null && ($result['ok'] ?? false))
        <div class="sx-form">
            @if ($this->questionsLeft() > 0)
                <form wire:submit="ask" x-on:submit="setTimeout(() => toEnd(), 50)">
                    <textarea
                        wire:model="question"
                        wire:loading.attr="disabled"
                        wire:target="ask"
                        rows="1"
                        required
                        maxlength="{{ \Simplify\Explain\Services\FollowUp::LENGTH }}"
                        enterkeyhint="send"
                        dir="auto"
                        aria-label="{{ __('simplify-explain::explain.follow_ask') }}"
                        placeholder="{{ __('simplify-explain::explain.follow_ask') }}"
                        x-on:input="$el.style.height = 'auto'; $el.style.height = ($el.scrollHeight + 2) + 'px'"
                        x-on:keydown.enter="if (! $event.shiftKey && ! $event.isComposing) { $event.preventDefault(); $el.form.requestSubmit() }"
                    ></textarea>
                    <x-filament::button type="submit" icon="tabler-send" wire:loading.attr="disabled" wire:target="ask">
                        {{ __('simplify-explain::explain.follow_send') }}
                    </x-filament::button>
                </form>
            @endif
            {{-- explain: none (this is Explain's own error, in Explain's own window) --}}
            @if ($followError !== null)
                <small class="sx-error" role="alert" wire:loading.remove wire:target="ask">{{ $followError }}</small>
            @elseif ($followUps === [])
                <small>{{ __('simplify-explain::explain.follow_start', ['max' => \Simplify\Explain\Services\FollowUp::MAX]) }}</small>
            @elseif ($this->questionsLeft() > 0)
                <small>{{ trans_choice('simplify-explain::explain.follow_left', $this->questionsLeft(), ['left' => $this->questionsLeft()]) }}</small>
            @else
                <small>{{ __('simplify-explain::explain.follow_done', ['max' => \Simplify\Explain\Services\FollowUp::MAX]) }}</small>
            @endif
        </div>
    @endif
</div>
