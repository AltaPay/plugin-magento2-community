// ***********************************************
// This example commands.js shows you how to
// create various custom commands and overwrite
// existing commands.
//
// For more comprehensive examples of custom
// commands please read more here:
// https://on.cypress.io/custom-commands
// ***********************************************
//
//
// -- This is a parent command --
// Cypress.Commands.add('login', (email, password) => { ... })
//
//
// -- This is a child command --
// Cypress.Commands.add('drag', { prevSubject: 'element'}, (subject, options) => { ... })
//
//
// -- This is a dual command --
// Cypress.Commands.add('dismiss', { prevSubject: 'optional'}, (subject, options) => { ... })
//
//
// -- This will overwrite an existing command --
// Cypress.Commands.overwrite('visit', (originalFn, url, options) => { ... })

// Wait until the checkout loader is gone, otherwise it covers the Place Order button
Cypress.Commands.add('waitForLoader', () => {
    cy.get('.loading-mask', { timeout: 30000 }).should('not.be.visible')
})

// Flush the Magento cache once the admin scripts are loaded, the click handlers need them
Cypress.Commands.add('flushMagentoCache', () => {
    cy.window().its('setLocation', { timeout: 30000 }).should('be.a', 'function')
    cy.get('#flush_magento').click()
    cy.get('.message-success', { timeout: 30000 }).should('be.visible')
    cy.window().its('confirmSetLocation', { timeout: 30000 }).should('be.a', 'function')
    cy.get('#flush_system > span').click()
    cy.get('.action-primary > span').click().wait(60000)
})
