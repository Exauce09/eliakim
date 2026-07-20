import { onMounted, onUnmounted, ref, watch } from 'vue';

export function useScrollReveal(options = {}) {
    const el = ref(null);
    const isVisible = ref(false);
    let observer = null;

    const observe = () => {
        if (!el.value || observer) return;
        observer = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    isVisible.value = true;
                    if (options.once !== false) {
                        observer?.unobserve(entry.target);
                    }
                } else if (!options.once) {
                    isVisible.value = false;
                }
            },
            { threshold: options.threshold ?? 0.12, rootMargin: options.rootMargin ?? '0px 0px -30px 0px' },
        );
        observer.observe(el.value);
    };

    onMounted(() => {
        observe();
        requestAnimationFrame(() => {
            if (!el.value || isVisible.value) return;
            const rect = el.value.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                isVisible.value = true;
            }
        });
    });

    watch(el, () => observe());

    onUnmounted(() => observer?.disconnect());

    return { el, isVisible };
}
