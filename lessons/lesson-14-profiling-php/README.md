# WordPress Profiling: Find the PHP Code That Slows a Page

🎬 **Watch the lesson:** https://youtu.be/W_grJMDOoMg  
▶️ **Full playlist:** https://youtube.com/playlist?list=PLb08u3hzX6fmSB91z4Cxe8JXttkUqdqbM

---

- `course-pickup/`: the training plugin, slow on purpose, with 30,000 invented addresses. `variant.txt` chooses the version: A sorts on every request, B reads the full sorted file, C reads the first 12 rows. **Never install it on a public site.**
- `lab-tools/import.php`: sorts the addresses and writes the file for B (`ordered`) or C (`first`). Run it only from the command line.
- `full/setup.ps1`: unpacks Webgrind. Download the official archive first and save it as `remake/webgrind.zip`.
- `full/serve.ps1` and `full/stop.ps1`: start and stop the local viewer.
- `full/build-list.ps1` and `full/compare.ps1`: build version C, then compare its list with version A.

The scripts use the folders and the PHP version of my computer. Change the paths at the top before you run them.

The numbers of the lesson, and how they were measured: `lab-guide.md`. Your numbers will differ.
