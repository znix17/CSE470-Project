import { ref, watch } from 'vue';

const theme = ref(localStorage.getItem('theme') || 'light');

// Watch for changes and apply class
watch(theme, (newTheme) => {
    const html = document.documentElement;
    if (newTheme === 'dark') {
        html.classList.add('dark');
    } else {
        html.classList.remove('dark');
    }
    localStorage.setItem('theme', newTheme);
});

// Initialize on page load
if (theme.value === 'dark') {
    document.documentElement.classList.add('dark');
}

export function useTheme() {
    const toggle = () => {
        theme.value = theme.value === 'dark' ? 'light' : 'dark';
    };
    return { theme, toggle };
}
