# AI usage log

> Assignment requirement: record 5–10 important AI prompts/interactions. Replace or expand these notes with the actual prompts you used and the real mistakes you observed while building and testing. Do not claim an AI mistake happened unless you personally verified it.

## Interaction 1 — Requirement analysis
**Prompt:** "Act as a senior business analyst. Convert the Visitor Photo Slideshow assignment into functional requirements, non-functional requirements, assumptions and acceptance criteria."

**Result/use:** Used the output to break the work into visitor upload, admin moderation and display modules.

## Interaction 2 — Database schema
**Prompt:** "Design a normalized MySQL schema for visitors, photos, administrators and photo consent. Include keys, constraints and SQL."

**Result/use:** Reviewed the relationships and imported the schema into phpMyAdmin.

## Interaction 3 — PHP upload handling
**Prompt:** "Write a PHP upload handler using PDO prepared statements. Validate MIME type, file size, number of files and consent. Use random filenames."

**Result/use:** Used the generated handler as a starting point and tested invalid file types and oversized files.

## Interaction 4 — Admin authentication
**Prompt:** "Implement an administrator login using password_hash/password_verify, sessions and CSRF protection."

**Result/use:** Used password hashes rather than storing a plain-text password.

## Interaction 5 — Slideshow
**Prompt:** "Create a responsive browser slideshow that cycles through server-provided image paths every five seconds."

**Result/use:** Added a display page intended for a TV or computer browser.

## AI mistakes to document after testing

### Mistake 1 — Fill in after you observe a real issue
- **What the AI suggested:**
- **How I noticed it:** (for example, the test case or error message)
- **How I corrected it:**
- **How I verified the fix:**

### Mistake 2 — Fill in after you observe a real issue
- **What the AI suggested:**
- **How I noticed it:**
- **How I corrected it:**
- **How I verified the fix:**

## Reflection
Explain which code you changed yourself, which tests you ran, and which parts you can explain during the demo.
