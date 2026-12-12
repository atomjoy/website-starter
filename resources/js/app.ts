import SettingsLayout from '@/layouts/settings/Layout.vue';
import WebsiteLayout from '@/layouts/WebsiteLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { initializeTheme } from '@/composables/useAppearance';
import { initializeFlashToast } from '@/lib/flashToast';
import { createI18n } from "vue-i18n";
import { lang } from "@/lang";

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';
const i18n = createI18n(lang);
const noLayout = ["Welcome"];

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        if (noLayout.some((prefix) => name.startsWith(prefix))) return null;
        if (name.startsWith("auth/")) return AuthLayout;
        if (name.startsWith("settings/")) return [AppLayout, SettingsLayout];        
        if (name.startsWith("website/")) return WebsiteLayout;
        return AppLayout;
    },
    withApp: (app) => {
        app.use(i18n);

        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#7ee100',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

// This will listen for flash toast data from the server...
initializeFlashToast();
