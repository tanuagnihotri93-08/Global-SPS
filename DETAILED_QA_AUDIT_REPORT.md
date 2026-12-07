# Global SPS Detailed QA Audit Report

**Project:** Global SPS  
**Audit date:** 2026-12-07  
**Result:** **Pass with observations** — no confirmed Critical or High severity defects found in the tested scope. Follow-up remains for the low-priority findings and browser/configuration limitations below.

## 1. Scope and Safety

The audit covered the public Laravel website, customer portal, and Admin CMS after the database migration. The preview server at `http://127.0.0.1:8004` used the isolated MySQL database `global_sps_qa_20261207`, not the configured application database `global_sps`. Test submissions, user-role changes, and temporary CRUD records were made only in that QA clone.

No application source, routes, migrations, production database, or configuration files were changed. No deployment or migration command was run. The temporary QA editor credential was changed only in the isolated QA database to allow role testing; the production account/database was not touched.

## 2. Test Summary

| Check group | Count | Result |
|---|---:|---|
| Public page/viewport render checks | 72 | Pass |
| CMS page/viewport render checks | 90 | Pass |
| Manual functional checks | 46 | Pass, except observations QA-01/QA-02 |
| Combined manual checks | 208 | Pass with observations |
| Automated Laravel suite | 35 tests / 220 assertions | Pass |

The full suite was rerun with `php artisan test` and completed successfully in 8.21 seconds. The suite configuration uses SQLite `:memory:`; browser interactions separately exercised the MySQL QA clone. These two forms of verification are not equivalent, so MySQL-specific automated CI coverage is still recommended.

## 3. Pages and Responsive Checks

### Public website

The following 12 page groups were checked at each of 320, 375, 768, 1024, 1440, and 1920 px:

- Home
- About
- CoreLINK
- Products
- News
- Accessories / Spares
- Solutions
- Upcoming Solutions
- Contact
- Login
- Register
- Customer Portal

### Admin CMS

The following 15 page/route variations were checked at the same six viewport widths:

- Dashboard
- Products list, create, edit, and Trash/Restore view
- Categories list, create, and edit
- Enquiries list and detail
- Users list, view, and edit
- Settings
- Profile

### Visual and browser observations

- No horizontal document overflow, broken images, failed page/asset requests, or layout failures were found in the 162 responsive render checks.
- No application JavaScript errors were seen on normal page loads. During deliberate role-denial requests, the browser recorded expected HTTP 403 responses.
- A transient Chromium `aria-hidden` focus warning occurred during automated registration navigation; see QA-02. It was not independently reproduced with a human keyboard/screen-reader workflow.
- No screenshots were saved because no reproducible visual defect was identified.
- No objective load-time benchmark was collected.

## 4. Functional Test Cases

### Public forms and account flows

- Contact form: invalid/empty submission showed field errors; valid submission created an enquiry.
- CoreLINK and Spares forms: invalid submissions showed errors; valid submissions created enquiries.
- Contact honeypot: filled hidden field was rejected.
- Duplicate Contact submission: repeating the same valid submission created a second enquiry (QA-01).
- Authentication: invalid login feedback and successful login were checked; admin sign-out completed.
- Registration: empty submission showed validation errors; a valid customer registration reached the customer dashboard.
- Form markup included CSRF tokens; server-side validation remained active even though some forms disable browser-native validation.

### Product management

- Empty required fields were rejected.
- Uploading a non-image file was rejected with image/type validation errors; no product was created.
- A draft product was created and edited, published, moved to Trash, and restored successfully.
- Existing automated tests passed for valid image upload and replacement.

### Categories and enquiries

- A temporary category was created, edited, marked inactive, and deleted successfully.
- A QA enquiry status was changed successfully.
- Repeated Contact submissions were retained as separate records; no deduplication behavior was observed.

### Authentication, authorization, and role enforcement

- Unauthenticated requests to `/admin/dashboard`, `/admin/products`, `/admin/users`, and `/admin/settings` returned HTTP 302 to `/login`.
- Admin login reached the CMS; logout returned to the public site.
- Editor login succeeded. Dashboard, products, product creation, categories, and own profile were accessible. Direct requests to enquiries, users, and settings returned HTTP 403.
- The temporary Editor role was changed to User and restored to Editor; the user table reflected both changes.
- A registered normal User was blocked from `/admin/dashboard`, `/admin/products`, `/admin/categories`, `/admin/enquiries`, `/admin/users`, and `/admin/settings` with HTTP 403.
- Route middleware declares role/permission checks in [`web.php`](routes/web.php#L44). No role-permission bypass was reproduced.
- No standalone role/permission editor route was present; role assignment was exercised through User Management.

## 5. Findings by Classification

### Confirmed vulnerabilities

**None found in the scope tested.** This does not constitute a penetration test. SQL-injection payload testing and exhaustive security testing were not performed.

### Functional behavior / potential user-facing issues

#### QA-01 — Low — Duplicate Contact submission creates another enquiry

- **Location:** [`ContactController::submit`](app/Http/Controllers/ContactController.php#L17), especially enquiry creation at line 21; Contact form in [`contact.blade.php`](resources/views/pages/contact.blade.php#L37).
- **Evidence:** Two identical valid Contact submissions were accepted by the isolated QA environment and appeared as separate inbox records.
- **Impact:** A double-click, retry, or refresh/resubmit can create duplicate work in the enquiry inbox. Legitimate repeated requests are also possible, so this behavior alone is not a vulnerability.
- **Recommendation:** If accidental duplicates are operationally costly, use an idempotency token or a user-visible duplicate confirmation with a short, carefully scoped time window. Avoid blanket rejection of legitimate follow-up inquiries.

### Accessibility / usability observations

#### QA-02 — Low — Custom validation focus behavior requires manual verification

- **Location:** [`contact.blade.php`](resources/views/pages/contact.blade.php#L37), [`register.blade.php`](resources/views/auth/register.blade.php#L37), and [`site.js`](public/js/site.js#L22).
- **Evidence:** Contact and registration forms use `novalidate`. Server-side validation worked and displayed field-level errors. During automated registration, Chromium logged a transient warning that a focused field was inside an `aria-hidden` region during navigation.
- **Impact:** Native browser validation is intentionally bypassed, and focus/announcement behavior for assistive-technology users may be less predictable. No validation bypass was observed.
- **Recommendation:** Verify with keyboard-only and screen-reader testing. Consider native `required` attributes where compatible with the custom validation UI, and move focus to an error summary or first invalid field when errors are returned.
- **Classification:** Observation, not a confirmed accessibility defect.

### Potential configuration risk

#### QA-03 — Medium, conditional — Debug mode enabled in local environment

- **Location:** [`.env`](.env#L2) (`APP_ENV=local`, `APP_DEBUG=true`).
- **Evidence:** These values were read locally. Tested public pages did not expose a debug page or stack trace.
- **Impact:** If the local settings were copied into a publicly reachable deployment, detailed error pages could disclose implementation details.
- **Recommendation:** Confirm deployment-provided `APP_ENV=production` and `APP_DEBUG=false`; do not rely on the local `.env` for staging or production configuration.
- **Classification:** Deployment risk only; no public exposure was confirmed.

### Test coverage recommendation

#### QA-04 — Low — Automated suite runs on SQLite, not MySQL

- **Location:** [`phpunit.xml`](phpunit.xml#L26-L27).
- **Evidence:** The complete automated suite passed, but PHPUnit config selects SQLite `:memory:`. The interactive CMS checks used the MySQL QA clone.
- **Impact:** Driver-specific differences may not be caught by the regular automated suite.
- **Recommendation:** Add a MySQL-backed CI smoke job or a documented MySQL staging test run. Keep SQLite tests for fast application-level coverage.

## 6. Security and Data Integrity Checks

- Guest access restrictions and role-specific 403 responses behaved as expected.
- Product CRUD, publication state, soft-delete, and restore behaved as expected in the QA clone.
- Category create/update/status/delete and enquiry status update succeeded in the QA clone.
- Invalid product image upload was rejected. Valid image upload/replacement behavior is covered by passing automated tests in `ProductCmsTest`.
- Public Contact, CoreLINK, and Spares POST routes have `throttle:10,1` middleware in [`web.php`](routes/web.php#L25).
- CSRF fields were present in tested forms. No CSRF bypass was tested.
- No SQL-injection probes were executed; database query security should be verified through code review and dedicated security testing.
- No secret values are included in this report.

## 7. Browser and Verification Limitations

- The page/viewport matrix used the integrated VS Code Chromium browser.
- Installed browser versions were Chrome 158.0.8127.89 and Edge 158.0.4370.61. Separate headless rendering attempts exited without producing DOM or screenshot output; independent Chrome and Edge page rendering remains unverified.
- Performance was not measured with a timing or load-testing tool.
- Screen-reader behavior for QA-02 requires manual verification.
- No screenshots were saved; no visual defect was reliably reproduced.

## 8. Final QA Status

**Pass with observations; not a full release sign-off.** The tested pages and core public/CMS flows worked on the isolated MySQL preview. No Critical or High finding was confirmed. Before staging sign-off:

1. Verify the registration/contact error focus behavior with keyboard and assistive technology.
2. Confirm production-safe debug settings.
3. Perform independent Chrome and Edge rendering checks.
4. Add or run a MySQL-backed automated smoke test.
5. Decide whether duplicate Contact submission handling is needed operationally.
