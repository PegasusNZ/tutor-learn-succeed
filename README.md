# Tutor-learn-succeed

**Extension key:** `tutor_learn_succeed` · **Composer:** `pegasus-media-it/tutor-learn-succeed` ·
**Version:** 1.2.2 · **TYPO3:** 13.4 LTS and 14 · **Licence:** GPL-2.0-or-later

Tutor-learn-succeed shows step-by-step tutorials as a slideshow on your website. Each step can show text, an
image, a video or an audio file, a key point and a tip. A step can also ask a multiple-choice question. At the end
the visitor sees which answers were right or wrong, and if they scored below the pass mark they are asked to
go through the tutorial again.

![Intro card](Documentation/Images/intro.png)

## Contents

1. [What the visitor sees](#what-the-visitor-sees)
2. [Installation](#installation)
3. [Configuration](#configuration)
4. [Creating a tutorial](#creating-a-tutorial)
5. [Adding the tutorial to a page](#adding-the-tutorial-to-a-page)
6. [Headings and alignment](#headings-and-alignment)
7. [Customising the look](#customising-the-look)
8. [Updating the extension](#updating-the-extension)
9. [Limitations](#limitations)
10. [Troubleshooting](#troubleshooting)
11. [Changelog](#changelog)

## What the visitor sees

1. **Intro card.** The tutorial's topic and name, its duration, the number of steps and questions, the pass
   mark and a **Start** button.
2. **Steps.** One step at a time, with a progress bar ("Step 2 of 6"). **Continue** moves on and **Back** goes to
   the previous step (from step 1, back to the intro card).
3. **Questions.** If a step has a question, Continue shows the question and its answers. Picking an answer moves
   to the next step. Back returns to the step's lesson; answering again replaces the earlier answer.
4. **End screen.** The closing text, the score ("You answered 2 of 3 questions correctly") and each question
   marked **Correct** or **Wrong** with the answer given. Below the pass mark the visitor is asked to start again;
   **Start again** goes straight back to step 1.

**Keyboard:** the **spacebar** works like Start and Continue (it does nothing on a question or the end screen,
so answers are always picked on purpose). If a button, link or video player has focus, the spacebar keeps its
usual job there. With several tutorials on one page, it acts on the one last used, or the first one in view.

**Audio:** when a step has an audio file, it starts playing as the step opens, and when it finishes the show
moves on by itself: to the step's question if it has one, otherwise to the next step. Some browsers block audio
that starts by itself; the visitor then presses play, and the show still moves on when it ends. Videos do not
advance the show.

On laptops and larger screens each step uses two columns:

| Step has…            | Left column               | Right column                                         |
|----------------------|---------------------------|------------------------------------------------------|
| an image or audio    | the image or audio player | title, description, key point, tip, Back / Continue  |
| no image or video    | title and description     | key point, tip, Back / Continue                      |
| a question           | title and question        | answers and Back                                     |

**Steps with a video** (an uploaded video, YouTube or Vimeo) always use one column: the title, then the video,
then the text and buttons below it. The video is centred and limited in height so that it fits on the screen
with the title above it; if it would run off the bottom, the page scrolls to the tutorial when the step opens.

On phones, and wherever the plugin area is narrower than 760 px, everything is in one column with the title
first.

A **Full screen** button sits at the top right. It uses the browser's full-screen mode (Esc or the button
leaves it). On iPhones, which do not support this, the tutorial fills the browser window instead.

| Step with an image | Question | End screen |
|---|---|---|
| ![Step with an image](Documentation/Images/step-media.png) | ![Question](Documentation/Images/question.png) | ![End screen](Documentation/Images/end.png) |

![On a phone](Documentation/Images/phone.png)

## Installation

### Composer (recommended)

If the extension is not on Packagist, add it as a path repository in your site's `composer.json`, for example
with the extension in `packages/tutor_learn_succeed`:

```json
"repositories": [
    { "type": "path", "url": "packages/*" }
]
```

Then run:

```bash
composer require pegasus-media-it/tutor-learn-succeed:@dev
vendor/bin/typo3 extension:setup
vendor/bin/typo3 cache:flush
```

`extension:setup` creates the database tables.

### Extension Manager (non-Composer sites)

Upload `tutor_learn_succeed_1.2.2.zip` in **Admin Tools › Extensions**, or install it from the TYPO3 Extension
Repository, then activate it. Run **Admin Tools › Maintenance › Analyze Database Structure** if the tables are not
created automatically.

## Configuration

### 1. Include the TypoScript

Use **one** of these:

- **Site sets (TYPO3 13.4 and 14):** in **Site Management › Sites**, edit your site and add the set
  **Tutor-learn-succeed** under *Sets for this Site*.
- **TypoScript template record:** in the template record of your root page, add **Tutor-learn-succeed
  (tutor_learn_succeed)** under *Include TypoScript sets / Include static (from extensions)*. Include it after
  *Fluid Content Elements*.

### 2. Create a folder for the tutorials

Create a page of type **Folder** (for example "Tutorials") to hold the tutorial records, and note its page ID.

### 3. Set the tutorials folder

- With site sets: **Site Management › Settings** › *Tutor-learn-succeed* › **Tutorials folder (page UID)**.
- With a template record: set the constant `tutorLearnSucceed.storagePid` to the folder's page ID.

This folder is used when the plugin lists all tutorials. A tutorial chosen directly in a plugin can live in any
folder.

### TypoScript reference

| Setting | Default | Meaning |
|---|---|---|
| `plugin.tx_tutorlearnsucceed.persistence.storagePid` | `{$tutorLearnSucceed.storagePid}` | Folder the tutorial list reads from |
| `plugin.tx_tutorlearnsucceed.view.templateRootPaths` | `EXT:tutor_learn_succeed/Resources/Private/Templates/` | Add a higher key to override templates |
| `plugin.tx_tutorlearnsucceed.view.partialRootPaths` | `EXT:tutor_learn_succeed/Resources/Private/Partials/` | Same for partials |
| `plugin.tx_tutorlearnsucceed.view.layoutRootPaths` | `EXT:tutor_learn_succeed/Resources/Private/Layouts/` | Same for layouts |

## Creating a tutorial

In the **List** module, open your tutorials folder and create a **Tutorial** record.

### Tutorial fields

**General tab**

| Field | Notes |
|---|---|
| Name | Required. Shown on the intro card and above the steps. |
| Topic | Optional. Shown small above the name on the intro card and in the tutorial list. |
| Duration | Roughly how long it takes (hours:minutes). Shown as "about 15 min". |
| Steps | Counted automatically when you save. |
| Questions | Counted automatically when you save. |
| Correct answers to pass | How many questions must be answered correctly to pass. `0` means there is no pass mark. If it is higher than the number of questions, all questions must be right. |

**Lessons tab:** the steps, in order. Use **Add lesson** to create one, and drag to reorder. Hidden lessons are
skipped.

**Closing text tab:** rich text shown on the end screen above the score, for example *"You may feel taller.
I hope you enjoy this exercise."*

### Lesson fields (each step)

**General tab**

| Field | Notes |
|---|---|
| Title | Required. |
| Description | Rich text. |
| Key point | One line, shown highlighted. |
| Tip | Shown in a separate highlighted box. |

**Image, video or audio tab**

| Field | Notes |
|---|---|
| Image | One image (jpg, png, gif, webp, svg and other common types). |
| Video or audio | One file: mp4, webm, ogg/ogv, mp3, m4a or wav, or a **YouTube or Vimeo link** (use *Add media by URL*). A video puts the step in one column with the text below it. Tick **Autoplay** in the file's properties to start a video when its step opens; it plays with sound (TYPO3 on its own would mute it). |

If a lesson has both, the video or audio is shown above the image. When the visitor moves to another step, any
video or audio on the previous step stops.

**Question (optional) tab**

| Field | Notes |
|---|---|
| Question | The question text. |
| Answer 1–3 | At least two answers are needed; Answer 3 can be left empty. |
| Correct answer | Which answer is right (1, 2 or 3). |

A lesson only counts as a question when it has question text **and** at least two answers.

## Adding the tutorial to a page

1. On the page, add a content element: **Tutor-learn-succeed › Tutorial slideshow**.
2. On the **Plugin** tab, pick a **Tutorial**.
   - Leave it empty to show a **list of all tutorials** in the tutorials folder. Each name links to that tutorial,
     and its end screen gets a *Back to all tutorials* link.
3. Save. The page can be cached: the slideshow runs in the visitor's browser.

## Headings and alignment

The tutorial titles follow the **Header** fields of the plugin's own content element (General tab):

| Field | Effect |
|---|---|
| **Alignment** (left / center / right) | Applies to the tutorial name, the topic on the intro card, every step title and the end-screen title. |
| **Type** (Layout 1–5) | Heading level of the tutorial name (H1–H5, default H2). Step titles use the next level down. |
| **Type: Hidden** | Hides the tutorial name; step titles still show. |
| **Header Class** | Added to the tutorial name's classes, if your site package provides this field (core TYPO3 does not). |

The content element's own **Header** text, if filled in, is shown above the tutorial as normal.

## Customising the look

The styles are in `EXT:tutor_learn_succeed/Resources/Public/Css/tls.css` and are loaded only on pages with the
plugin. Colours are CSS variables on `.tls`, so the simplest change is in your site's CSS:

```css
.tls {
    --tls-accent: #8a3ffc;  /* buttons, progress bar, key point */
    --tls-good: #1e7b3a;    /* "Correct" */
    --tls-bad: #b3261e;     /* "Wrong" and the fail message */
}
```

Main classes: `.tls-intro` (intro card), `.tls-step`, `.tls-content`, `.tls-question`, `.tls-answer`,
`.tls-keypoint`, `.tls-tip`, `.tls-end`, `.tls-closing`, `.tls-button`, `.tls-button-start`,
`.tls-fullscreen-toggle`.

To change the markup, copy the templates from `Resources/Private/` into your site package and add their paths
with a higher key, for example `plugin.tx_tutorlearnsucceed.view.templateRootPaths.10 = EXT:my_site/...`. Keep
the `data-action`, `data-answer`, `data-correct` and `tls-*` class names the script relies on.

Front-end texts (buttons, messages) are in `Resources/Private/Language/locallang.xlf`; backend labels are in
`locallang_db.xlf`. Add translations as `de.locallang.xlf` and so on.

## Updating the extension

After replacing the files with a new version, run:

```bash
vendor/bin/typo3 extension:setup
vendor/bin/typo3 cache:flush
```

`extension:setup` adds any new database fields. If a new field does not appear, flush the caches first and run
it again.

## Limitations

- **Scores are not saved.** Results only exist in the visitor's browser until they leave the page.
- **Answers can be seen in the page source.** The slideshow runs in the browser, so it is meant for learning,
  not for exams.
- One image and one video or audio file per step.
- Up to three answers per question, with one correct answer.

## Troubleshooting

| Problem | Fix |
|---|---|
| A video plays in Safari but not in Firefox or Chrome | The file is a QuickTime file (common from Macs and iPhones). Since 1.2.2 the slideshow plays these as MP4 anyway; for best results, export it as MP4 (H.264 + AAC), e.g. `ffmpeg -i in.mp4 -c copy -movflags +faststart out.mp4`. |
| A large video takes long to start | Compress it, e.g. `ffmpeg -i in.mp4 -c:v libx264 -crf 24 -preset veryfast -c:a aac -b:a 128k -movflags +faststart out.mp4`. |
| *"Content Element … has no rendering definition"* | The TypoScript is not included, or (with a template record) Fluid Content Elements is not included before it. See [Include the TypoScript](#1-include-the-typoscript). |
| The tutorial list is empty | Set the tutorials folder ([step 3](#3-set-the-tutorials-folder)), and check the tutorials are not hidden. |
| Steps or Questions show 0 | Save the tutorial once; the counts are updated on save. |
| A step's question does not appear | Fill in the question text and at least two answers. |
| A new field is missing after an update | Run `extension:setup` after flushing caches. |
| Everything shows at once and buttons do nothing | JavaScript is blocked or failed to load; check the browser console for `tls.js`. |

## Changelog

### 1.2.2 (2026-12-13)

- Videos saved as QuickTime (often the case from Macs and iPhones, even with an .mp4 name) now play in
  Firefox and Chrome too. TYPO3 showed them as an image, which only Safari could play.

### 1.2.1 (2026-12-13)

- Videos with *Autoplay* ticked are no longer muted: the slideshow starts them, with sound, when their step
  opens, instead of all of them starting silently when the page loads.

### 1.2.0 (2026-12-13)

- Steps with a video show the text below the video on large screens too.
- Videos are centred and sized to fit on the screen (also in full screen and for YouTube/Vimeo).

### 1.1.0 (2026-12-11)

- Spacebar works like Start and Continue.
- Audio plays when its step opens, and the show moves on when the audio ends.

### 1.0.0 (2026-12-10)

- Tutorial and Lesson records with automatic step and question counts.
- Slideshow plugin with intro card, Back and Continue, optional questions, score, pass mark and closing text.
- Two-column layout on wide screens; full-screen button.
- Tutorial titles follow the content element's header alignment and type.
- Works on TYPO3 13.4 and 14.
