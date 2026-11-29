# Manual Test Plan – Visitor Photo Slideshow

## 1. Test Environment

- Operating System: Windows
- Local Server: XAMPP
- Backend: PHP
- Database: MySQL
- Browser: Google Chrome
- Test Date: 29 November 2026
- Application: Visitor Photo Slideshow

## 2. Test Results

| Test ID | Test Description | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| T01 | Open visitor page | Visitor page opens successfully | Visitor page opened and upload form was visible | Pass |
| T02 | Open visitor upload form | Name, email, photo and consent fields are visible | Form fields and upload controls were visible | Pass |
| T03 | Open admin login page | Admin login page opens | Administrator login form was displayed | Pass |
| T04 | Open admin dashboard | Admin dashboard opens after authentication | Dashboard opened and displayed all four photo counters | Pass |
| T05 | Open slideshow page | Slideshow page opens | Slideshow page opened and displayed the welcome message because no approved photos were available | Pass |
| T06 | Upload valid photo | Photo is saved and receives pending status | Not tested yet | Not Run |
| T07 | Returning visitor | Existing visitor record is reused for the same email | Not tested yet | Not Run |
| T08 | Submit without consent | Upload is rejected | Not tested yet | Not Run |
| T09 | Upload unsupported file | Unsupported file is rejected | Not tested yet | Not Run |
| T10 | Upload photo larger than 5 MB | Oversized photo is rejected | Not tested yet | Not Run |
| T11 | Select more than 10 photos | Submission is rejected | Not tested yet | Not Run |
| T12 | Login with invalid credentials | Login is refused | Not tested yet | Not Run |
| T13 | Approve a photo | Photo becomes eligible for slideshow display | Not tested yet | Not Run |
| T14 | Reject a photo | Rejected photo is excluded from slideshow | Not tested yet | Not Run |
| T15 | Hide an approved photo | Hidden photo is excluded from slideshow | Not tested yet | Not Run |
| T16 | Automatic slideshow | Approved photos rotate every five seconds | Not tested yet | Not Run |
| T17 | Concurrent uploads | Different uploads are saved without overwriting each other | Not tested yet | Not Run |
| T18 | CSRF protection | Invalid or missing CSRF token is rejected | Not tested yet | Not Run |

## 3. Screenshot Evidence

Screenshots are stored in the `tests/screenshots/` folder.

| Screenshot | Description |
|---|---|
| `01-visitor-page.png` | Main visitor page |
| `02-visitor-form.png` | Visitor name, email and photo upload form |
| `03-consent-upload-controls.png` | Photo selection and consent checkbox |
| `04-admin-login.png` | Administrator login page |
| `05-admin-dashboard.png` | Administrator dashboard showing photo statistics |
| `06-slideshow-empty.png` | Slideshow page showing the welcome message when no approved photos are available |

## 4. Observations

1. The visitor page opened successfully.
2. The visitor form and consent controls were visible.
3. The administrator login page opened successfully.
4. The administrator dashboard was accessible and displayed zero uploaded photos.
5. The slideshow page opened successfully but no approved photos were available to display.
6. Uploading, moderation and automatic slideshow rotation still need functional testing.

## 5. Test Summary

- Total test cases: 18
- Passed: 5
- Failed: 0
- Not Run: 13

The results above reflect only the screenshots and observations available on 29 November 2026. Update this section after performing the remaining tests.

## 6. Conclusion

The main visitor, administrator and slideshow pages were accessible in the local XAMPP environment.

Further testing is required to verify photo uploads, consent validation, administrator moderation, database operations and automatic slideshow functionality.