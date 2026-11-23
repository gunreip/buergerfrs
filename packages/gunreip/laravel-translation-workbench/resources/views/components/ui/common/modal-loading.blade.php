{{-- Mount directly inside flux:modal. Explicit targets exclude background polling. --}}
@props(['target', 'text' => __('Loading…'), 'delay' => true])

<x-ui.loading.lazy-indicator
    :overlay="true"
    role="status"
    :target="$target"
    :text="$text"
    :delay="$delay"
    data-workbench-modal-loading
    x-data="{
        init() {
            const dialog = this.$el.closest('dialog');
            if (!dialog || this.$el.parentElement !== dialog) return;
            this.align = () => {
                Object.assign(this.$el.style, {
                    top: dialog.scrollTop + 'px',
                    left: dialog.scrollLeft + 'px',
                    width: dialog.clientWidth + 'px',
                    height: dialog.clientHeight + 'px',
                    right: 'auto',
                    bottom: 'auto',
                });
            };
            dialog.addEventListener('scroll', this.align, { passive: true });
            this.resizeObserver = new ResizeObserver(this.align);
            this.resizeObserver.observe(dialog);
            this.align();
            this.removeScrollListener = () => dialog.removeEventListener('scroll', this.align);
        },
        destroy() {
            this.resizeObserver?.disconnect();
            this.removeScrollListener?.();
        }
    }"
/>
