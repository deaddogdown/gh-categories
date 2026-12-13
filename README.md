# gh-categories

A simple, unbloated, single-file PHP app to organize your GitHub repositories on your own local server.

If you have hundreds of repos, GitHub's native project management can feel like a spreadsheet with no columns. **gh-categories** solves this by giving you a fast, dark-mode, single-page interface to tag, sort, and filter your repositories into custom categories. 

No databases. No build steps. No `node_modules`. Just drop it on your PHP server and go.

<img width="1366" height="580" alt="ScreenRecord_20261213-084054" src="https://github.com/user-attachments/assets/a25eb077-f805-4d1f-af58-45d2ade97797" />

## Features

* **Fast Tagging:** Add custom category "pills" and click to assign them to repos.
* **Two Views:** 
  * **Category View:** See a clean, nested tree of your repos grouped by your tags.
  * **Repo List:** A flat view of everything, perfect for batch-tagging and filtering.
* **Instant Filtering:** Search by repo name or description, or click "Untagged only" to quickly find repos that need a category.
* **Description Fetching:** Lazily pulls repo descriptions and links directly from the GitHub API.
* **Sticky UI:** The filter bar and category pills freeze at the top of the screen so you never lose context while scrolling.
* **Zero Configuration:** Just boot it up, type your GitHub username in the header, and click "Fetch Repos". It saves everything to simple, flat JSON files.

## Installation

Because this app relies entirely on your local filesystem to store data (no database required), you just need a web server with PHP installed (PHP 7.4+ recommended).

1. cd to your www folder
2. **Clone the repo:**
   ```
   git clone https://github.com/deaddogdown/gh-categories.git
   ```
3. visit the url in your browser "http://localhost/gh-categories/"
4. Enter your github username in the name field and tap save.
5. Tap "Fetch Repos" and wait while the script runs.
6. Switch to "Repo List" and create your own tags.
7. A tag array adds to every repo entry, and at this point you can click on one tag per repo entry.
8. To speed this up, enable "untagged only". As soon as an entry is tagged, it removes from "Repo List" when "untagged only" is enabled, and starts to build your Catergory view immediately.
9. Switch back to "Category" view at any time to see your neatly categorized repo list.

Every repo entry has a settings link and a "visit repo" link. You can visit the settings page for any of your repo's on github by clicking the small gear icon, and if you wish to visit your repo on github, click the "visit repo" button.

Categorizing and ordering your repos now lets you look at github with a fresh set of eyes. Booyakasha👊
