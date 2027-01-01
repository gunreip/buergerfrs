@blaze(fold: true)

@props([
    'interactive' => null,
    'position' => 'top',
    'align' => 'center',
    'content' => null,
    'kbd' => null,
    'toggleable' => null,
    'delay' => 1000,
])

@php
    if (($wireModel = $attributes->wire('model')) && $wireModel->directive && !$wireModel->hasModifier('self')) {
        unset($attributes[$wireModel->directive]);

        $wireModel->directive .= '.self';

        $attributes = $attributes->merge([$wireModel->directive => $wireModel->value]);
    }
@endphp

<?php if ($toggleable): ?>
<ui-dropdown
    data-flux-tooltip
    position="{{ $position }} {{ $align }}"
    {{ $attributes }}
>
    {{ $slot }}

    <?php if ($content !== null): ?>
    <flux:tooltip.content :$kbd>{{ $content }}</flux:tooltip.content>
    <?php endif; ?>
</ui-dropdown>
<?php else: ?>
<ui-tooltip
    data-flux-tooltip
    position="{{ $position }} {{ $align }}"
    {{ $attributes }}
    @if ($interactive) interactive @endif
    x-data="{
        timer: null,
        delay: {{ (int) $delay }},
        init() {
            const content = this.$el.querySelector('[data-flux-tooltip-content]');
            if (!content) return;

            const cancelDelay = () => {
                clearTimeout(this.timer);
                this._ready = false;
            };

            if (!this.$el.hasAttribute('interactive')) {
                // Close before Tab moves focus, or Flux can restore the old trigger.
                this.$el.addEventListener('keydown', (event) => {
                    if (event.key !== 'Tab' && event.key !== 'Escape') return;
                    cancelDelay();
                    if (event.key === 'Tab' && content.matches(':popover-open')) content.hidePopover();
                });
                this.$el.addEventListener('focusout', cancelDelay);
            }

            if (this.delay <= 0) return;

            // Verhindert das sofortige Öffnen des Popovers durch <ui-tooltip>
            content.addEventListener('beforetoggle', (e) => {
                if (e.newState === 'open' && !this._ready) {
                    e.preventDefault();
                    clearTimeout(this.timer);
                    this.timer = setTimeout(() => {
                        if (!content.isConnected) return;
                        this._ready = true;
                        content.showPopover();
                    }, this.delay);
                }
            });

            this.$el.addEventListener('pointerleave', (e) => {
                if (this.$el.contains(e.relatedTarget)) return;
                cancelDelay();
            });
        }
    }"
>
    {{ $slot }}

    <?php if ($content !== null): ?>
    <flux:tooltip.content :$kbd>{{ $content }}</flux:tooltip.content>
    <?php endif; ?>
</ui-tooltip>
<?php endif; ?>
