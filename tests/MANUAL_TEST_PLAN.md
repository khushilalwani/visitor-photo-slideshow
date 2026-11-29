# Manual Test Plan

Record the actual result and date after running each test. Do not mark a test as passed until you have performed it.

| ID | Test | Steps | Expected result | Actual result |
|---|---|---|---|---|
| T01 | New visitor | Submit a name, new email, one valid JPG and consent | Visitor and photo are saved; photo is pending | Not run |
| T02 | Returning visitor | Upload again using the same email | Existing visitor record is reused; new photo is linked to it | Not run |
| T03 | Missing consent | Submit without checking consent | Upload is rejected | Not run |
| T04 | Invalid format | Try a PDF or renamed non-image file | Upload is rejected | Not run |
| T05 | Oversized photo | Upload a file larger than 5 MB | Upload is rejected | Not run |
| T06 | Too many photos | Select more than 10 files | Submission is rejected | Not run |
| T07 | Admin login | Log in with correct credentials | Admin dashboard opens | Not run |
| T08 | Invalid login | Use an incorrect password | Login is refused | Not run |
| T09 | Approve photo | Approve a pending photo | Photo becomes eligible for display | Not run |
| T10 | Reject photo | Reject a pending photo | Photo is excluded from display | Not run |
| T11 | Hide photo | Hide an approved photo | Photo is excluded from display | Not run |
| T12 | Slideshow | Open display page with multiple approved photos | Photos rotate every five seconds | Not run |
| T13 | Concurrent uploads | Submit uploads from two browser sessions close together | Files are saved with different names and records do not overwrite each other | Not run |
| T14 | CSRF protection | Submit a POST without a valid token | Request is rejected | Not run |

## Test environment
- OS:
- PHP version:
- MySQL/MariaDB version:
- Browser:
- Test date:
