# Release decision | Keep gift wrapping, hold the update

**I would keep the existing cart-only calculation.** The update makes the store inspect the published catalog when it needs to check only the products in the basket. In this local test, a single Beanie triggered 254 product checks instead of one.

The median wait for a quantity update rose from 305.780 to 396.262 ms. Cart and checkout document waits also crossed our investigation limits. The homepage stayed within its limit. These are [local measurements](lab-guide.md), not customer traffic.

**The shopper's original complaint is still open.** The correct amount appeared in the page markup after about two seconds with either version. The response arrived earlier. The reduced-motion experiment points to the loading state as a separate lead. Review that interaction on real devices with the accessibility team before promising a visible improvement.

Reject the shared cache. The Belt shopper received the Beanie shopper's offer count. Reversing their order made the Beanie shopper lose eligibility. Returning to the original calculation passed both orders, empty carts and product tag changes.

## Before release

- Engineering should test mixed baskets, variations, discounts, tax, shipping and the final payment journey on staging. Verify the rollback against any database migrations.
- The release owner should compare equal traffic windows by route, version and device. Track failed cart updates, checkout errors, slow POST responses and when the correct total becomes visible. Review field interaction data separately. Agree on traffic volume and alert limits before rollout.
- Stop rollout for an incorrect offer or checkout failure. Investigate persistent timing deterioration against the matched baseline. Roll back if confirmed and repeat the same two-shopper checks.

## Where to look next

Browser waits before a request starts lead back to script and interaction work in Lesson 13. A long PHP callback calls for Lesson 14 profiling. A stale answer calls for checking key scope and invalidation before adding another cache. A fast home page alone cannot settle a cart incident.
