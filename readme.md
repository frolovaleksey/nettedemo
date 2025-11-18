Nettedemo – Feature Overview
============================

This repository hosts a small demo built on [Nette 3.2](https://nette.org) that showcases a curated set of features you can reuse in your own admin-style apps. Instead of a blank skeleton, the project comes with opinionated modules that illustrate how to wire presenters, forms, repositories, translations, and UI helpers together.


Feature Highlights
------------------

### Authentication & Onboarding
- Email-free username/password login handled by `SignPresenter` with graceful error messaging and flash notifications.
- Registration form that hashes passwords with `Nette\Security\Passwords` before persisting users to the `users` table.
- Guarded presenters (`AuthorPresenter`, `BookPresenter`) that automatically redirect non-authenticated visitors to the sign-in page for any mutating action.
- Sign-out action that clears the user session and returns to the login screen.

### Author Registry Module
- Paginated author listing (two records per page by default) powered by `Nette\Utils\Paginator`, suitable for datasets that will grow over time.
- Create/update form built via `AuthorFormFactory`, providing reusable validation rules and server-side error rendering for each field.
- Delete handler with optimistic validation that protects against removing non-existent authors while providing user feedback.
- Tightly scoped repository layer (`AuthorRepository`) that extends a generic `ModelRepository` and exposes helpers such as `getAllAuthors()` for related modules.

### Book Catalog Module
- List view that composes books with their linked authors using SQL joins and `GROUP_CONCAT`, reducing N+1 queries when rendering tables.
- Quick search box that filters the list by author first name without reloading the presenter.
- Pagination matching the author list so both screens feel consistent.
- Multi-author editing form that renders a multi-select widget, persists the book entry, and synchronizes pivot-table rows (`book_author`).
- Optional cover upload that stores sanitized filenames under `www/uploads` and keeps the previous image when no new file is provided.
- Inline edit/delete links plus optimistic confirmation dialogs, keeping CRUD interactions simple while still safe.

### Localization & UI Polish
- Latte templates rely on the `_{locale.*}` macro, making every headline/button translation-ready out of the box (English strings live in `app/lang/en/locale.en.neon`; add your own locales with the same structure).
- Reusable flash message component used across presenters to surface success, warning, and error messages in a unified style.
- Tailwind-inspired utility classes already applied in templates so you can drop in Tailwind or keep the generated HTML/CSS split.

### Infrastructure & Extensibility
- Central `RouterFactory` that demonstrates how to expose friendly routes (e.g., `/author/<page>`) while preserving the fallback `<presenter>/<action>` mapping.
- Abstract `ModelRepository` encapsulating `Nette\Database\Explorer` interactions so additional repositories only specify their table name.
- Dedicated presenters per module placed under `app/Presentation/*`, keeping view logic and templates alongside each other for easier navigation.
- Config files under `config/` wired for local overrides (`local.neon`) and ready for further modularization.
