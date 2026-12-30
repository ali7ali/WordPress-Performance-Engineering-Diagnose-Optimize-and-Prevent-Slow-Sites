# Slow WooCommerce Cart After an Update: Find the Real Cause

🎬 **Watch the lesson:** https://youtu.be/1HkXWhXHpVU  
▶️ **Full playlist:** https://youtube.com/playlist?list=PLb08u3hzX6fmSB91z4Cxe8JXttkUqdqbM

---

- `exercise.md`: the case, for you to try first. `report.md`: a worked answer.
- `course-wrap/`: the training extension. It has a slow version and a wrong cache on purpose. **Never install it on a public site.**
- `lab-tools/install.ps1` and `lab-tools/scale.php`: set up the extension and add 240 test products. Make a backup first.
- `lab-tools/journey.mjs` and `lab-tools/audit.mjs`: the browser test and the comparison rounds. `gate.py` checks the saved results against the limits.
- `lab-tools/motion.mjs`, `isolation.mjs` and `fresh.mjs`: the motion test, the test with two shoppers and the test with an edited product.

The scripts use the folders, the PHP version and the site address of my computer. Change them before you run anything.

The numbers of the lesson, and how they were measured: `lab-guide.md`. Your numbers will differ.

## Local setup and recovery

You can complete the exercise from the Capture Log alone. The scripts reproduce my Windows lab and need the same test data. Only use them on an isolated, disposable copy. Never use a store with real customers. Block outbound mail and payments.

1. Back up the files and database and verify you can restore them. Keep backups outside the public folder. Run from this lesson folder. Use PowerShell 7, PHP, WP-CLI, Node with `playwright-core` available in this project, installed Chrome and Python 3.
2. Match the local HTTPS address in the plugin and scripts, the site paths in `install.ps1`, `wp.ps1`, `db.sh`, `audit.mjs` and the PHP paths for your Local version. Replace `YOUR_LOCAL_SITE_ID` with the directory name for this test site in Local's run folder. Keep the guards that check the site. The training scripts assume a Beanie at ID 43 priced at $18.00, another product at ID 44 without the gift tag, a $36.00 total for two Beanies, and the English block cart and checkout. Check all IDs, slugs, selectors and expected totals before running anything.
3. Create `work` and `lab-results` in this lesson folder. Only after verifying your backup, create the local marker file `site-backup/ready` here. The marker does not create a backup. Run `./lab-tools/install.ps1` once. It copies the PHP files, adds the tag and enables tracing for diagnosis. If you need the larger catalogue, run `./lab-tools/wp.ps1 eval-file lab-tools/scale.php` once. This creates published test products.
4. Rename `trace.on` to `trace.off` in the installed plugin before comparisons. Each job needs a fresh output file. Run these commands in order.

```text
node lab-tools/audit.mjs warm warm
node lab-tools/audit.mjs baseline baseline
node lab-tools/audit.mjs compare comparison
python lab-tools/gate.py update
python lab-tools/gate.py fix
```

5. The timing check can exit with a warning when the candidate is slower. Test correctness separately. Set the installed plugin's `release.txt` to `fix`. Run `node lab-tools/isolation.mjs AB fix`, then `node lab-tools/isolation.mjs BA fix`. Run `node lab-tools/fresh.mjs` only on the test copy. It removes and restores the gift tag. Check the tag after any interruption.
6. Restore your original files and database, including the original product tags and plugin state. Confirm the test products, tracing and training code are gone. Keep results and backups private.
