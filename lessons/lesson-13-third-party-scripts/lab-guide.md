# Lesson 13 · Third-party scripts lab

Start with the [viewer instructions](README.md). The file names in this log identify the tests I ran. The README lists the files included for you to use.

## Safe setup

Use a disposable local copy. Record active plugins and back up the database and files. Keep the archive and login details private. Never enable two optimization plugins together. Check existing host features too. In this lab Hummingbird is off before Optimazz starts. Page caching stays off throughout the comparisons. The earlier Hummingbird state is not the control.

Use a signed-out window. Open the product, contact page and cart. Keep the browser, viewport, cache policy, consent state and observation window fixed. In Network, inspect the request URL, Type and Initiator. The page may embed a document that then loads many scripts. Record each integration's owner, purpose, required pages, failure mode and rollback step.

## Walkthrough

- In Network, filter for recaptcha. Right-click the API file, choose Block requests → Block request URL. Reload. Confirm the blocked row. Remove the rule in Request conditions and reload. Verify that the request returns. Avoid blocking the entire Google domain.
- In Optimazz → File Optimization, check the JavaScript master switch, Delay JS until interaction and its match list. The lab used google.com/recaptcha/ and kept Delay all scripts off. Test without touching the page, then with the keyboard. If a critical dependency waits, undo the rule or try Never delay for its exact identifier and recheck. The plugin also merges built-in patterns. This is a diagnostic test. Leave delay off for the final comparison.
- Prefer a form plugin's page rules. In this local integration the script belongs only on /course-contact/. The local training plugin deliberately loaded the script on unrelated pages. On a real single-page integration use the condition directly inside your own enqueue callback. Inventory popup and translated forms first. This test plugin must stay local.
- In Optimazz → Media enable the module and Replace YouTube embeds with a preview. Purge any applicable caches. Verify the image, the absence of the embed request before input and the player after activation. Test keyboard, touch and mouse. Confirm the title, focus order, captions, visible controls and layout on the actual devices you support. Turn the feature off if it breaks a required task.
- In the editor keep the address and directions link outside a closed Details block. Put the map inside, check the rendered iframe for loading="lazy" and repeat the Network test. If the editor strips the iframe, use a supported embed integration or the link. Do not bypass content permissions.
- Repeat the form test, add a product to the cart and verify its identity. On a real staging shop also test consent choices and sandbox checkout. Undo one change at a time if a check fails.

## Capture Log · Performance Demo · 27 Dec 2026

Local WooCommerce Beanie, ID 43. Public v2 test widget and local submission handler, the Lesson 2 video, Tower Bridge pickup example. The template omitted the excerpt iframe, so the lab inserts it after the product heading via a block render filter. The product description uses explicit lazy iframe markup in details. These are constructed fixtures. No artificial service slowdown. Optimazz 1.1.9, WooCommerce 11.4.1, Query Monitor 4.0.6. The settings were checked in wp-admin.

Fresh Chrome contexts, 1280 × 672 CSS pixels, scale 1.5, desktop, no artificial throttling. Count external HTTP(S) request **attempts** across frames to 4500 ms after DOMContentLoaded. Blocked attempts count too. Main-document LCP is the last observed entry at that point. No claim about iframe paint, field LCP, main-thread cost or INP. Other recording activity and external network variance limit timing comparisons. Use medians and ranges within each group only.

| Test | Runs | External attempts, median (range) | LCP ms, median (range) |
|---|---:|---:|---:|
| A · original | 5 | 20 (20–20) | 1068 (852–1236) |
| A · block checkbox API | 5 | 19 (19–19) | 1116 (1000–1484) |
| B · routed control | 5 | 20 (20–20) | 1236 (984–2044) |
| B · block player document | 5 | 3 (3–3) | 1180 (940–1336) |
| C · original | 3 | 20 (20–20) | 1388 (1184–1476) |
| C · contact only | 3 | 18 (17–18) | 1176 (1140–1528) |
| C · contact only plus preview | 3 | 1 (1–1) | 1144 (1024–1212) |

### Functional checks

- delay.json · In the contact test the API request came at 4551 ms from the harness start, before the first input at or after 7674 ms. The 4000 ms fallback comes from JsModule.php, not a measured wait from navigation. The UI's interaction-only wording is incomplete.
- form.json and clip 06 · Empty input produced “Please complete the checkbox.” Completing the public widget and posting to the local handler returned “Test accepted. No email sent.” The empty case is a local guard. The public keys cannot evaluate real bot rejection.
- playback.json · One desktop activation per method. From the input event to the first media playing event in the browser, mouse 2081 ms, Enter 1406 ms, Space 1338 ms. Different runs cannot rank input methods. The purchase button document position was effectively unchanged at the two samples. No continuous CLS measurement. Focus was on a DIV at sampling, so check focus movement manually before adopting this pattern. The separate recorded keyboard take reached the preview by Tab.
- original.json and after.json · Chrome Device Toolbar, iPhone 16, 393 × 852, DPR 3, touch enabled, iPhone user agent. In the original run the player request started without a tap. After the fix the thumbnail was requested at 858 ms, touch sent at 7488 ms, embed requested at 7520 ms from the recording clock. This is one sequence, not time to playback or real iOS evidence.
- map.json · No map request in the closed observation window. The Google Maps document request followed opening. This says nothing about other browsers or whether other Google services made contact.
- cart.json · The shop confirmed Beanie was added. No order, payment or email. No checkout or cart latency measurement.

## Independent exercise and grading

A client wants to delay every script because the page score improved. Their form also appears in a footer popup. Show why the single-page guard is now wrong. Find the trigger, test the popup on an unrelated product, and propose a scope that includes every required location. Deliver a Network trace, matched control, a successful and rejected test, a keyboard check and rollback instructions. Pass only if the learner can distinguish a removed request from a deferred one, explain which feature still needs it and qualify the timing evidence.

## Interpreting the comparison

The tests rotated the order. Early blocking attempts missed the player frame and were excluded. Group B applied routing to both versions. Group C changed the WordPress configuration. The remaining external request went to i.ytimg.com. The LCP ranges overlapped.

### Supplemental Capture Log · 29 December 2026

Archived Optimazz includes/Modules/Js/JsModule.php, loader_js, line 596 uses 4000 ms. No plugin changes.
