import { expect } from '@playwright/test'
import { ADMIN, client } from '../helpers.js'

export const APP_URL = '/index.php/apps/vitalog/'

/** Fixe la langue de l'interface du compte admin (via l'API de provisioning). */
export async function setLanguage(language) {
	const admin = await client(ADMIN)
	for (const key of ['language', 'locale']) {
		const value = key === 'locale' ? (language === 'fr' ? 'fr_FR' : 'en_US') : language
		// l'API de provisioning répond parfois en erreur transitoire juste après un rechargement de l'app : on réessaie
		await expect(async () => {
			const response = await admin.context.put(`/ocs/v2.php/cloud/users/${ADMIN.user}`, { data: { key, value } })
			expect(response.status(), await response.text()).toBe(200)
		}).toPass({ timeout: 15_000 })
	}
	await admin.dispose()
}

export async function openApp(page) {
	await page.goto(APP_URL)
	await expect(page.getByRole('button', { name: 'New appointment' }).or(page.getByRole('button', { name: 'Nouveau rendez-vous' })).first()).toBeVisible()
	// la liste a fini de charger
	await expect(page.locator('.list__loading, .loading-icon').first()).toHaveCount(0)
}

export const nav = (page, name) => page.locator(`[data-test="nav-${name}"]`)
export const items = (page) => page.locator('[data-test^="appointment-"]')
/** Filtre la liste des rendez-vous sur une période (« All appointments », « Upcoming », « Past »). */
export async function period(page, name) {
	await page.locator('[data-test="filter-button"]').click()
	await page.getByRole('radiogroup', { name: 'Period' }).getByText(name, { exact: true }).click()
	await page.keyboard.press('Escape')
}
export const dialog = (page) => page.getByRole('dialog')

/** Choisit une option d'un NcSelect identifié par son libellé. */
export async function choose(page, label, option) {
	const field = dialog(page).last().getByRole('combobox', { name: label })
	await field.click()
	// NcSelect découpe les libellés en deux <span> (ellipse) : on filtre sur le texte du DOM plutôt que sur le nom accessible
	await page.locator('[role="option"]').filter({ hasText: option }).first().click()
}

/** Valeur affichée d'un NcSelect (le combobox est l'<input> ; la valeur est dans le conteneur vue-select). */
export function selected(page, label) {
	return dialog(page).last()
		.locator('.v-select', { has: page.getByRole('combobox', { name: label }) })
}

const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']

/**
 * Saisit une date et une heure (« 2030-03-15T09:30 », ou '' pour vider) dans le NcDateTimePicker du formulaire.
 * Le champ suit la locale Nextcloud du compte (en_US dans les tests) : « Mar 15, 2030, 9:30 AM ».
 * On valide par Tab : Entrée enverrait le formulaire.
 */
export async function fillDateTime(locator, iso) {
	let text = ''
	if (iso) {
		const [, year, month, day, hours, minutes] = iso.match(/^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2})$/)
		const hour12 = Number(hours) % 12 || 12
		text = `${MONTHS[Number(month) - 1]} ${Number(day)}, ${year}, ${hour12}:${minutes} ${Number(hours) < 12 ? 'AM' : 'PM'}`
	}
	await locator.fill(text)
	await locator.press('Tab')
	if (text) {
		await expect(locator).toHaveValue(text)
	}
}

/**
 * Remplit un champ et vérifie que la valeur est bien restée : dans de rares cas (~1 %) le champ se vide juste après la saisie
 * le temps d'un rendu, avant de se stabiliser ; on réessaie jusqu'à ce que la valeur tienne.
 */
export function fill(locator, value) {
	return expect(async () => {
		await locator.fill(value)
		await expect(locator).toHaveValue(value, { timeout: 500 })
	}).toPass({ timeout: 10_000 })
}

/**
 * Saisit une spécialité dans le champ (liste de suggestions + création) : on valide l'option proposée pour la valeur tapée.
 * Le champ Contact apparaît après une recherche asynchrone et peut reprendre le focus : on réessaie jusqu'à ce que l'option s'affiche.
 */
export async function typeSpecialty(page, value) {
	const field = dialog(page).last().getByRole('combobox', { name: 'Specialty' })
	const option = page.locator('[role="option"]').filter({ hasText: value }).first()
	await expect(async () => {
		await field.click()
		await field.fill(value)
		await expect(option).toBeVisible({ timeout: 1000 })
	}).toPass({ timeout: 10_000 })
	await option.click()
}
