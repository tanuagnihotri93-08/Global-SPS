# Global SPS QA Testing Report

**Date:** 2026-12-07  
**Status:** Pass with low-priority observations and cross-browser follow-up  
**Scope:** Public website and Laravel CMS after the SQLite-to-MySQL migration  
**Change control:** No application source, routes, migrations, or production database were modified. Browser form and CRUD writes were confined to the isolated `global_sps_qa_20261207` QA database.

## Summary

- **162 responsive page checks** passed across six viewports: 320, 375, 768, 1024, 1440, and 1920 px.
- **46 manual functional checks** covered public forms, registration/login, CMS CRUD, and access control.
- **Automated suite:** 35 passed, 220 assertions (`php artisan test`).
- No broken images, failed page/asset requests, horizontal document overflow, or application JavaScript errors were observed in the page/viewport checks.
- No confirmed Critical or High severity vulnerability was found in the checks performed.
- Three observations are recorded below: duplicate Contact submissions, client-side/accessibility validation behavior, and local debug configuration. None demonstrates an exposed production vulnerability.

## Pages and Viewports Checked

**Public website:** Home, About, CoreLINK, Products, News, Accessories/Spares, Solutions, Upcoming Solutions, Contact, Login, Register, and Customer Portal.

**Admin CMS:** Dashboard; Products list/create/edit and Trash/Restore; Categories list/create/edit; Enquiries list/detail; Users list/view/edit; Settings; Profile.

**Viewports:** 320, 375, 768, 1024, 1440, 1920 px.

## Functional Results

| Area | Result |
|---|---|
| Public enquiry forms | Contact, CoreLINK, and Spares rejected invalid submissions and accepted valid submissions. The Contact honeypot rejected a filled value. |
| Duplicate submission | Repeating an identical Contact submission created another enquiry in the QA database; see QA-01. |
| Authentication | Invalid and valid sign-in, admin sign-out, empty registration validation, and successful customer registration were exercised. |
| Product CMS | Required-field validation, rejection of a non-image upload, create, edit, publish, soft-delete, and restore passed. |
| Categories | Create, edit, active/inactive status, and delete passed. |
| Enquiries | Status update passed. |
| Roles and routes | Guest admin requests redirected to `/login`; Editor access to products/categories/profile worked while enquiries/users/settings returned 403; a normal User received 403 for admin routes. |
| Image uploads | Invalid image type was rejected in the browser. Existing automated tests for valid upload and image replacement passed. |
| CSRF and validation | Tested forms included CSRF tokens and server-side validation remained active. Public POST routes are rate-limited in `routes/web.php`. |

## Findings

1. **QA-01 — Low — Repeated Contact submissions create separate enquiries.**  
   Confirmed in the isolated QA database. This is a duplicate-inbox risk for accidental resubmission, not a confirmed security vulnerability. See [`ContactController.php`](app/Http/Controllers/ContactController.php#L17). Consider a request idempotency key or a carefully scoped duplicate warning if accidental retries are a concern.

2. **QA-02 — Low — Validation relies on custom feedback; one focus warning needs manual accessibility verification.**  
   The Contact and registration forms use `novalidate`; empty submissions displayed server-side errors and did not bypass validation. During automated registration, Chromium logged a transient `aria-hidden` focus warning while navigating after submission. This was not established as a reproducible user-facing defect. See [`contact.blade.php`](resources/views/pages/contact.blade.php#L37), [`register.blade.php`](resources/views/auth/register.blade.php#L37), and [`site.js`](public/js/site.js#L22). Verify keyboard and screen-reader behavior manually; consider native `required` semantics and deliberate focus placement for errors.

3. **QA-03 — Medium, conditional deployment risk — Local debug mode is enabled.**  
   The current local `.env` reports `APP_ENV=local` and `APP_DEBUG=true`. No public debug disclosure was observed. Confirm staging/production environment overrides `APP_DEBUG=false` and uses production-safe environment settings before deployment. See [`.env`](.env#L2).

4. **QA-04 — Low — Automated tests do not use MySQL.**  
   The full suite passes, but [`phpunit.xml`](phpunit.xml#L26) configures SQLite `:memory:`. The browser QA did exercise the isolated MySQL clone, but CI should include a MySQL-backed smoke job to catch driver-specific regressions.

## Browser and Measurement Limits

- Visual and interaction checks used the integrated VS Code Chromium browser.
- Chrome 158.0.8127.89 and Edge 158.0.4370.61 are installed, but isolated headless rendering attempts produced no DOM or screenshot output. **Independent Chrome and Edge rendering is therefore not confirmed.**
- No objective page-load performance benchmark was collected.
- No screenshots were saved; no reproducible visual defect requiring evidence was identified.
- No standalone Roles/Permissions editor page was present; role assignments were tested through User Management and route access.
- SQL-injection payload testing and exhaustive manual screen-reader testing were not performed.

## Recommendation

Resolve or accept QA-01, verify QA-02 with keyboard/screen-reader testing, confirm QA-03 in deployment configuration, and run cross-browser Chrome/Edge plus a MySQL-backed CI smoke test before staging sign-off.
