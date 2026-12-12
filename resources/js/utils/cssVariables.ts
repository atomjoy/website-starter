// Lista kluczy dla `px`
export const PX_KEYS = ["size", "radius", "width", "height", "padding", "margin", "gap", "offset"];

// Popularne fonty
export const GOOGLE_FONTS: GoogleFontOption[] = [
    // Bezszeryfowe (Sans-serif) - najpopularniejsze do UI i widgetów
    { name: "Audiowide", family: "sans-serif" },
    { name: "Inter", family: "sans-serif" },
    { name: "Roboto", family: "sans-serif" },
    { name: "Open Sans", family: "sans-serif" },
    { name: "Orbitron", family: "sans-serif" },
    { name: "Montserrat", family: "sans-serif" },
    { name: "Poppins", family: "sans-serif" },
    { name: "Lato", family: "sans-serif" },
    { name: "Nunito", family: "sans-serif" },
    { name: "Work Sans", family: "sans-serif" },
    { name: "DM Sans", family: "sans-serif" },
    { name: "Plus Jakarta Sans", family: "sans-serif" },
    { name: "Rubik", family: "sans-serif" },
    { name: "Quicksand", family: "sans-serif" },

    // Szeryfowe (Serif) - eleganckie, klasyczne, redakcyjne
    { name: "Playfair Display", family: "serif" },
    { name: "Merriweather", family: "serif" },
    { name: "Lora", family: "serif" },
    { name: "PT Serif", family: "serif" },
    { name: "Libre Baskerville", family: "serif" },

    // Stałej szerokości (Monospace) - techniczne, do kodu lub liczb
    { name: "JetBrains Mono", family: "monospace" },
    { name: "Fira Code", family: "monospace" },
    { name: "Roboto Mono", family: "monospace" },
];

export type FontFamilyFallback = "sans-serif" | "serif" | "monospace" | "cursive" | "fantasy";

export interface GoogleFontOption {
    name: string;
    family: FontFamilyFallback;
}

// Dla danych z props
export interface WidgetCssSettings {
    // Kolory i tło
    color?: string;
    text_color?: string;
    background_color?: string;
    opacity?: number;

    // Typografia
    font_name?: string;
    font_family?: FontFamilyFallback;
    font_size?: number | string;
    font_weight?: number | string;
    line_height?: number | string;

    // Wymiary i odstępy
    border_radius?: number | string;
    padding?: number | string;
    gap?: number | string;
    width?: number | string;
    height?: number | string;

    [key: string]: string | number | boolean | undefined | null;
}

// Use: const widgetStyles = computed(() => cssVariables(settings.value));
export const cssVariables = (settings?: WidgetCssSettings): Record<string, string | number> => {
    if (!settings) return {};

    const vars: Record<string, string | number> = {};

    if (settings.font_name) {
        const fallback = settings.font_family || "sans-serif";
        vars["--widget-font-family"] = `'${settings.font_name}', ${fallback}`;
    }

    for (const [key, value] of Object.entries(settings)) {
        if (key === "font_name" || key === "font_family") continue;
        if (value === null || value === undefined || value === "" || typeof value === "boolean") continue;

        const cssKey = `--widget-${key.replaceAll("_", "-")}`;
        const needsPx = typeof value === "number" && PX_KEYS.some((suffix) => key.includes(suffix));
        vars[cssKey] = needsPx ? `${value}px` : value;
    }

    return vars;
};
