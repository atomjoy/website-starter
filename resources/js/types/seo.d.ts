// Typowanie $page.props.seo w template
import { PageProps as InertiaPageProps } from '@inertiajs/core'

export interface SeoData {
	title: string
	description?: string
}

declare module '@inertiajs/core' {
	interface PageProps extends InertiaPageProps {
		seo: SeoData
	}
}

// Aby $page.props.seo działało bezpośrednio w <template>
declare module 'vue' {
	interface ComponentCustomProperties {
		$page: {
			props: InertiaPageProps & {
				seo: SeoData
			}
		}
	}
}
