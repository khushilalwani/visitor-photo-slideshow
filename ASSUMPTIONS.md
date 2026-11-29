# Assumptions

1. **Visitor identity:** A visitor is identified by a unique email address. If the same email is used again, the existing visitor record is reused.
2. **Name changes:** If a returning visitor enters a different name, the visitor record is updated to the latest submitted name.
3. **Consent:** Each photo upload requires an explicit checkbox confirming the visitor has the right to share the photo and agrees to public display after approval. Consent is stored per photo.
4. **Moderation:** New photos are pending by default. Only an administrator-approved photo can appear in the slideshow.
5. **Display duration:** Each photo is shown for five seconds. This is configurable through `SLIDE_DURATION_SECONDS` in `config.php`.
6. **Supported images:** JPG/JPEG, PNG and WEBP are accepted. SVG, GIF, PDF and other formats are not accepted.
7. **Upload limits:** A maximum of 10 photos may be uploaded in one submission. Each photo may be up to 5 MB.
8. **Returning visitor photos:** Previously approved photos remain eligible for the slideshow when the visitor uploads again, provided their consent has not been withdrawn and the administrator has not hidden/rejected them.
9. **Concurrent uploads:** Each upload request is processed independently. Random server-generated filenames avoid filename collisions. The database uses transactions for visitor/photo/consent records.
10. **Admin account:** The first administrator is created through a one-time setup page. The setup page must be deleted immediately after use. Passwords are stored as hashes.
11. **Slideshow refresh:** The display page loads the approved photo list when opened. Refresh the browser to load photos approved after the page was opened.
12. **Photo removal:** The current prototype provides hide/show and reject actions. A visitor requests permanent deletion through the event administrator; self-service withdrawal is not implemented in this first version.
13. **Display location:** The slideshow is opened in a modern browser on a smart TV or computer and manually set to full-screen mode.
14. **Internet connection:** The prototype runs on the same local network/server. Public hosting and remote access are deployment choices outside this local XAMPP setup.
