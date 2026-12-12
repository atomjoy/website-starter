// Zamiana opacity (0-100) na dwuznakowy HEX (00-ff)
export const toHexAlpha = (opacity: number) => {
    const alpha = Math.round((opacity / 100) * 255);
    return alpha.toString(16).padStart(2, "0");
};
