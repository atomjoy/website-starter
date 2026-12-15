// Google fonts
export function loadFontName(name: string): void {
    const trimmedName = name.trim();
    if (!trimmedName) return;

    const formattedName = trimmedName.replace(/\s+/g, "+");
    const id = `font-${formattedName.toLowerCase()}`;

    if (document.getElementById(id)) return;

    // Kolejność prób od najszerszego zakresu wag do podstawowego
    const variants: readonly string[] = [
        ":wght@300..900", // Variable fonts do 900 (np. Orbitron, Montserrat)
        ":wght@300..700", // Variable fonts do 700 (np. Space Grotesk)
        ":wght@400;600;700;900", // Statyczne fonty z pełnym zakresem (np. Poppins, Roboto)
        ":wght@400;700", // Standardowe fonty (tylko Regular + Bold)
        "", // Fonty z jedną wagą (np. Bebas Neue, Anton)
    ];

    let attempt = 0;
    const link: HTMLLinkElement = document.createElement("link");
    link.id = id;
    link.rel = "stylesheet";

    const tryNextVariant = (): void => {
        if (attempt >= variants.length) {
            link.onerror = null; // Zapobiega ewentualnej pętli lub wyciekom pamięci
            return;
        }

        link.href = `https://fonts.googleapis.com/css2?family=${formattedName}${variants[attempt]}&display=swap`;
        attempt++;
    };

    link.onerror = tryNextVariant;
    tryNextVariant();

    document.head.appendChild(link);
}
