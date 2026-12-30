# Checklist: make your WordPress page faster for visitors

Work on a copy of your site first. Change one thing at a time.

1. **Test.** Open https://pagespeed.web.dev and test your page. Look at the real visitors first, then at the test. Look at Mobile **and** Desktop.
2. **Find the bad number**, and on which screen.

| Number | Good | Look for | Fix |
| --- | --- | --- | --- |
| LCP: the main picture or text shows | 2.5 s or less | The main photo at the top. Is it a background? Lazy? The same big file on every screen? | One normal image (in Elementor: the Image widget), not lazy |
| CLS: the page jumps | 0.1 or less | Something that comes in late: a message, a notice, an advert | Make it part of the page, show it over the page, or keep space for it on phone and desktop |
| INP: the answer to a click | 200 ms or less | Record a click in Chrome (F12, Performance), then open Bottom-up | Remove the tool, or load it only on the pages where you use it |

3. **Fix one thing.** If a plugin does the work (for example Smush or Hummingbird), let it finish first. Clear the page cache. Test again on both screens.
4. **Wait for the visitor data.** It covers 28 days, so a fix needs some weeks to show there completely.

For developers: use `wp_get_attachment_image()` with correct `sizes`; `fetchpriority="high"` only on one or two important pictures; put messages into the page; do little work per click and split long work.

Sources: the list at the end of `lesson-07-master-script.md`.
