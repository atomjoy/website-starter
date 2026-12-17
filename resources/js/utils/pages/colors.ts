export const BG_COLORS: readonly string[] = [
	'bg-amber-400',
	'bg-emerald-500',
	'bg-sky-500',
	'bg-indigo-500',
	'bg-rose-500',
	'bg-purple-500',
	'bg-teal-500',
	'bg-orange-400',
]

export function randomColor() {
	return '#' + ((Math.random() * 0xffffff) << 0).toString(16)
}

export const getColorById = (id: number): string => {
	return BG_COLORS[Math.abs(id) % BG_COLORS.length]
}

export const getColorByString = (text: string): string => {
	let hash = 0
	for (let i = 0; i < text.length; i++) {
		hash = text.charCodeAt(i) + ((hash << 5) - hash)
	}
	return BG_COLORS[Math.abs(hash) % BG_COLORS.length]
}
