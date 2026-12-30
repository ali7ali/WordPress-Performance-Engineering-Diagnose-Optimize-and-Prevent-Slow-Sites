# Lesson 7 lab guide

Start with the [viewer instructions](README.md). The file names in this log identify the tests I ran. The README lists the files included for you to use.

## Capture Log, run of 25 Dec 2026 (use these numbers)

The test page was `/weekend-bike-tour/` on Performance Demo with Elementor 4.4.4. The screen recordings show individual visits. Compare the medians below when judging a change.

10 logged-out first visits per version and screen, versions in turn, the second round backwards. Middle value; in brackets the middle half of the visits. The server's page cache was on and filled.
Limits are the ones Lighthouse uses: phone 412 px wide, Slow 4G, processor 4x slower; desktop 1350 px, 10 Mbps, 40 ms.
2 page loads hung and were done again: 8-no-tracker desktop, 8-no-tracker desktop. Cause not known.
An earlier run (24 Dec, `vitals-full.json`) with the title below the photo gave nearly the same numbers; it is not used in the lesson.

| Version | Screen | LCP ms | CLS | Click ms | CSS / JS files | KB |
| --- | --- | --- | --- | --- | --- | --- |
| 1. Start: photo as a CSS background, late notice, click tracker | phone | 10834 (10812-10855) | 0.157 | 432 (358-456) | 15 / 20 | 1608 |
|  | desktop | 1558 (1540-1560) | 0.075 | 72 (64-80) | 15 / 20 | 1609 |
| 2. One normal image widget (WordPress offers several sizes) | phone | 2280 (2228-2303) | 0.157 | 440 (384-532) | 16 / 20 | 612 |
|  | desktop | 746 (741-754) | 0.075 | 72 (64-80) | 16 / 20 | 847 |
| 3. Same, photo compressed with free Smush (Basic) | phone | 2240 (2218-2284) | 0.157 | 432 (354-472) | 16 / 20 | 607 |
|  | desktop | 716 (704-730) | 0.075 | 64 (64-64) | 16 / 20 | 812 |
| 4. Mistake: one photo for desktop, one for phone, Smush lazy loading on | phone | 6028 (6009-6038) | 0.157 | 440 (392-468) | 16 / 21 | 758 |
|  | desktop | 766 (757-772) | 0.075 | 64 (64-64) | 16 / 21 | 855 |
| 5. Phone photo left out of lazy loading | phone | 3174 (3156-3188) | 0.157 | 464 (428-484) | 16 / 21 | 758 |
|  | desktop | 990 (985-998) | 0.075 | 64 (64-64) | 16 / 21 | 1738 |
| 6. Image Prioritizer instead of Smush lazy loading | phone | 3188 (3132-3206) | 0.157 | 368 (336-408) | 16 / 21 | 754 |
|  | desktop | 972 (972-975) | 0.075 | 64 (64-64) | 16 / 23 | 1737 |
| 7. From 1: notice built into the page | phone | 10824 (10805-10836) | 0 | 416 (366-452) | 15 / 19 | 1607 |
|  | desktop | 1544 (1537-1558) | 0 | 64 (64-70) | 15 / 19 | 1609 |
| 8. From 1: click tracker removed | phone | 10804 (10788-10815) | 0.157 | 56 (56-56) | 15 / 19 | 1607 |
|  | desktop | 1552 (1548-1571) | 0.075 | 32 (32-32) | 15 / 19 | 1609 |
| 9. From 1: Hummingbird file optimization | phone | 10842 (10832-10856) | 0.157 | 464 (444-484) | 11 / 15 | 1606 |
|  | desktop | 1554 (1545-1560) | 0.075 | 64 (64-64) | 11 / 15 | 1607 |
| 10. All fixes (2, 3, 7, 8, 9) | phone | 2304 (2289-2332) | 0 | 72 (72-88) | 11 / 13 | 604 |
|  | desktop | 684 (677-691) | 0 | 32 (26-32) | 11 / 13 | 810 |
| 11. All fixes without 9 | phone | 2272 (2262-2287) | 0 | 64 (56-72) | 16 / 18 | 606 |
|  | desktop | 714 (708-720) | 0 | 32 (32-32) | 16 / 18 | 812 |

## What the numbers say

- Good limits (web.dev): LCP 2,500 ms, CLS 0.1, INP 200 ms. The start misses all three on the phone and passes all three on desktop. Version 10 passes all on both.
- One responsive photo: phone LCP 10,834 to 2,280 ms, desktop 1,558 to 746 ms.
- Compressing the photo made almost no difference: phone 2,280 to 2,240 ms, desktop 746 to 716 ms.
- Hummingbird's file optimization made fewer files, but no clear LCP gain: phone 10,834 to 10,842 ms; with all fixes 2,272 (without) and 2,304 ms (with). Its queue was empty before the visits, so it had finished. This is a small local page: a real site can give another result.
- A separate phone photo plus lazy loading: phone LCP 6,028 ms. Phone photo left out of lazy loading: 3,174 ms. Image Prioritizer: 3,188 ms, and it set the priority for each screen by itself. One responsive photo (2,280 ms) was the fastest and the simplest.
- Versions 5 and 6 were slower on desktop (990 and 972 ms) than version 4 (766 ms), and sent about twice the KB there.
- Click on the phone: 432 ms with the tracker, 56 ms without. It is one click on an FAQ title, not a full INP of a visit.

### Supplemental Capture Log · 29 December 2026

Separate Performance Demo Beanie page in Chrome. Local LCP 0.81 s, CLS 0.00 and INP unmeasured. Single run, no field assessment.
