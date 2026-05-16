/** @type {import('tailwindcss').Config} */
export default {
	content: [
		"./resources/**/*.blade.php",
		"./resources/**/*.js",
		"./resources/**/*.vue",
	],
	theme: {
		extend: {
			colors: {},
			fontFamily: {
					'inter': ['"Open Runde"', 'sans-serif']
			}
		},
	},
	plugins: [],
}
