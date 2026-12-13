export interface CustomPage {
	slug: string
	title: string
	link_name: string
	description: string
	content: string
	show_footer: boolean
	show_menu: boolean
	show_form: boolean
	header: boolean
	footer: boolean
}

export interface MarketingParams {
	utm_source: string | null
	utm_campaign: string | null
	utm_medium: string | null
	utm_term: string | null
	utm_content: string | null
}
