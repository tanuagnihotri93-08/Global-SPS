# STAGING FINAL QA REPORT

**Project:** Global SPS  
**Staging URL:** https://staging.betabytetechnologies.com/gps/  
**QA date:** 2026-12-07  
**Environment:** Chromium-integrated browser; Chrome 158.0.8127.89 and Edge 158.0.4370.61 installed  
**Final status:** **Fail – staging deployment has broken storage assets**

## Executive Summary

- No confirmed Critical or High severity security vulnerability was found.
- Public route loading is working for the tested pages.
- Header and footer navigation are present and internally consistent.
- No horizontal overflow was found at 320, 375, 768, 1024, 1440, or 1920 px.
- Empty-submission validation works on Login, Register, Contact, CoreLINK, and Spares.
- The staging environment has broken storage assets:
  - the configured settings logo returns HTTP 403 on every public page;
  - legacy product images on the Products page return HTTP 403.
- Valid form submissions and CMS authenticated workflows were not performed against production/staging data.

## Passed Checks

| Area | Result |
|---|---|
| Public route availability | PASS – `/`, `/about`, `/products`, `/news`, `/spares`, `/solutions`, `/corelink`, `/contact`, `/login`, `/register`, `/admin/login` returned 200 |
| Guest dashboard protection | PASS – `/dashboard` and `/admin/dashboard` redirected unauthenticated users to `/login` |
| Header navigation | PASS – links are rendered and point to staging `/gps/*` paths |
| Footer navigation | PASS – Products, CoreLINK, About, and Contact links are present |
| Mobile menu | PASS – opens and closes; `aria-expanded` changes false to true; menu remains within the 375 px viewport |
| Horizontal overflow | PASS – no overflow at 320, 375, 768, 1024, 1440, or 1920 px |
| Invalid login | PASS – invalid credentials returned a validation/authentication response |
| Register empty submission | PASS – name, email, and password required errors were shown |
| Contact empty submission | PASS – name, company, email, and message required errors were shown |
| CoreLINK empty submission | PASS – name, email, and message required errors were shown |
| Spares empty submission | PASS – first name, last name, and email required errors were shown |
| Page load speed | PASS – measured homepage DOM ready approximately 366 ms, load approximately 388 ms |
| Base assets | PASS – CSS and JavaScript assets loaded successfully on the tested homepage |

## Page and Viewport Coverage

Public pages checked:

- Home
- About
- Products
- News
- Accessories/Spares
- Solutions
- CoreLINK
- Contact
- Login
- Register

Admin route safety checked:

- `/admin/login`
- `/admin/dashboard`
- `/dashboard`

Responsive widths checked:

- 320 px
- 375 px
- 768 px
- 1024 px
- 1440 px
- 1920 px

## Found Issues

### STG-01 — High — Settings logo asset is blocked with HTTP 403

- **Severity:** High
- **Affected URL:** `https://staging.betabytetechnologies.com/gps/public/storage/settings/J5SLyKnm8EEtWXaRzcbrV5GNklIXRE4UjhRmvouj.png`
- **Evidence:** Direct request returned 403. Browser console reported a resource failure, and `img.naturalWidth` was zero.
- **Affected surfaces:** Logo and possibly settings-controlled branding on public pages.
- **Impact:** Users see broken branding on Home, About, Products, News, Spares, Solutions, CoreLINK, Contact, Login, and Register.
- **Recommended fix:** Verify the staging file exists under the deployed `public/storage/settings/` directory, verify `public/storage` is linked to the Laravel storage directory, and grant the web server read access. If the asset is not deployed, upload it or update the settings record to a valid image path.

### STG-02 — High — Legacy product images are blocked with HTTP 403

- **Severity:** High
- **Affected page:** `/products`
- **Evidence:** The following URLs returned HTTP 403:
  - `/gps/public/storage/products/legacy-global-ultra-series.png`
  - `/gps/public/storage/products/legacy-global-pro-series.png`
  - `/gps/public/storage/products/legacy-global-eco-series.png`
  - `/gps/public/storage/products/legacy-global-swing-shear.png`
  - `/gps/public/storage/products/legacy-global-std-series.png`
  - `/gps/public/storage/products/legacy-global-straight-cut.png`
- **Affected surface:** Public Products catalog.
- **Impact:** Product cards/catalog entries render without images. Direct 403 failures are visible in browser network and console logs.
- **Recommended fix:** Deploy the missing uploaded files, verify storage permissions and the `public/storage` symlink, and regenerate/repair the product image paths if they point to a missing staging location.

### STG-03 — Low — Sign-in link uses `/admin/login`

- **Severity:** Low
- **Affected URL:** Every public page header link points to `https://staging.betabytetechnologies.com/gps/admin/login`.
- **Evidence:** `/admin/login` returned 200 and rendered the public sign-in experience; the form posts to `/gps/login`.
- **Impact:** `/admin/login` currently works as an alias or renders the public login, so this is not confirmed broken. It may still be semantically confusing because the header should use the application login route.
- **Recommended fix:** Verify intended behavior and consistently point the public header to `/login`. Ensure `/admin/login` redirects to the correct login route or CMS login if it is meant to be the admin entry point.

### STG-04 — Low — Browser console contains HTTP 403 resource errors

- **Severity:** Low
- **Evidence:** Console and network logs showed 403 responses for storage resources.
- **Impact:** Browser errors expose deployment configuration problems and may contribute to poor user experience.
- **Recommended fix:** Resolve STG-01 and STG-02. Re-run a console/network capture after deployment to confirm all resource requests return 200 or expected 204/304 responses.

## Network and Asset Findings

Direct status checks:

| Resource/Route | Status |
|---|---:|
| `/gps/` | 200 |
| `/gps/about` | 200 |
| `/gps/products` | 200 |
| `/gps/news` | 200 |
| `/gps/spares` | 200 |
| `/gps/solutions` | 200 |
| `/gps/corelink` | 200 |
| `/gps/contact` | 200 |
| `/gps/login` | 200 |
| `/gps/register` | 200 |
| `/gps/dashboard` | 302 → `/gps/login` |
| `/gps/admin/login` | 200 |
| `/gps/admin/dashboard` | 302 → `/gps/login` |
| Settings logo storage URL | 403 |
| Legacy product storage URLs | 403 |

No document horizontal overflow was found at the tested widths.

## Browser Compatibility

- Integrated Chromium browser testing passed for page rendering and interaction smoke checks.
- Installed Chrome 158.0.8127.89 and Edge 158.0.4370.61 were identified.
- Independent headless Chrome/Edge DOM or screenshot output was not produced in this environment, so independent Chrome/Edge rendering remains unverified.
- No application JavaScript exception was observed. The only console/network failures were confirmed storage 403 responses.

## Screenshots

- A mobile 375 px browser screenshot was captured during responsive QA:
  `C:\Users\Tanu Agnihotri\AppData\Local\Temp\staging-gps-mobile-375.png`
- Browser screenshots showing the 375 px homepage and desktop homepage were also captured in the QA session.
- Screenshots are not stored as source-code changes.

## Security and Data-Safety Scope

- No valid public form submission was sent to staging.
- No account registration or CMS login with real credentials was attempted.
- No staging database or source-code modification was performed.
- No CMS CRUD operation was executed.

## Remaining Manual Verification

- Verify valid Contact, CoreLINK, and Spares submissions on staging with approved test data.
- Verify CMS login and role permissions using staging credentials.
- Verify Chrome and Edge separately with network and console capture.
- Test all CMS pages if staging credentials are provided.
- Verify storage permissions and the Laravel public-storage link.
- Run a Lighthouse or network waterfall page-speed tool if a formal Core Web Vitals result is required.

## Final Recommendation

Staging should not receive final release sign-off until STG-01 and STG-02 are fixed. The application routes and tested responsive layouts are functional, but broken settings and product storage assets make the deployed UI incomplete.
