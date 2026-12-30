# Incident | The cart feels slow

A merchant wants to keep the gift-wrap offer. After an update, the total seems slow to change. The homepage still opens quickly. The extension and the issue were built for this local exercise.

Pause before opening the answer. Pick a shopping action, a result that would be wrong even if it were fast, and a reason the merchant might still see a delay after a server fix.

## Audit sheet

Question | Your evidence
---|---
Which version, device, cache conditions and cart did you use? |
What did you measure on home, shop, product, cart and checkout? |
Which request actually changed the quantity? |
When did it start, finish and produce the expected total? |
Which clock tells you whether PHP is doing extra work? |
What result would disprove your first explanation? |
How did you test two independent carts in both orders? |
What happens after emptying a cart or changing eligibility? |
What decision would you send the merchant and what remains uncertain? |

Use the [Capture Log](lab-guide.md) for the setup, comparison table and decision rules. Compare each median with the investigation limit. Use your own baseline runs if you want to recalculate the limits. Treat the phone observations separately. Write a client recommendation before reading [the worked answer](report.md).

## Assessment

A complete answer identifies the request, separates callback work from browser wait and visible feedback, compares the same feature across versions, catches both stale quantity and cross-session errors, and specifies rollback and monitoring. A recommendation that accepts a wrong basket fails even if every timing passes. For transfer, repeat the reasoning for a corrected article headline across a preview, article, homepage, archive and unrelated story. Which pages depend on the change?
