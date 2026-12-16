// Dummy routes file simulating Laravel Wayfinder structure

export interface RouteDefinition {
	url: string
	method: 'get' | 'post' | 'put' | 'delete' | 'patch'
}

const createRoute = (url: string): RouteDefinition => ({
	url,
	method: 'get',
})

export const blog = () => createRoute('/blog')
export const services = () => createRoute('/services')
export const contact = () => createRoute('/contact')
export const aboutus = () => createRoute('/about-us')
export const faqs = () => createRoute('/faqs')
export const works = () => createRoute('/works')
export const categories = () => createRoute('/categories')
export const employees = () => createRoute('/employees')
export const projects = () => createRoute('/projects')
export const references = () => createRoute('/references')
