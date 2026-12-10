# Tutor-learn-succeed (`tutor_learn_succeed`)

TYPO3 13.4 and 14 extension for step-by-step tutorials. Each step (lesson) can show text, an image, a video or audio file
(or a YouTube/Vimeo link), a key point and a tip. A step can also ask an optional multiple-choice question with
up to three answers. At the end the user sees which answers were correct or wrong; if the score is below the
tutorial's target they are asked to start again.

Separate from Book-Treat-Record, so it can later be offered to patients as a service there.

## Records

**Tutorial**: Name, Topic, Duration, Steps (auto counted), Questions (auto counted), Correct answers to pass,
Closing text (shown on the end screen),
and an inline list of Lessons.

**Lesson**: Title, Description (rich text), Key point, Tip, Image, Video or audio, Question, Answer 1-3,
Correct answer. A lesson counts as a question when it has a question and at least two answers.

## Install (Composer path repository)

After updating, run `vendor/bin/typo3 extension:setup` so new fields are added to the database.

1. Copy this folder next to your other local packages and add it as a path repository, then:
   `composer require pegasus-media-it/tutor-learn-succeed:@dev`
2. `vendor/bin/typo3 extension:setup` and `vendor/bin/typo3 cache:flush`
3. Add the site set **Tutor-learn-succeed** to your site (or include the static TypoScript
   "Tutor-learn-succeed" in a TypoScript template record).
4. Create a folder for tutorials and set **Tutorials folder (page UID)** in the site settings
   (or the `tutorLearnSucceed.storagePid` constant).

## Plugin

Insert the **Tutorial slideshow** content element. Pick a tutorial on the Plugin tab, or leave it empty to list
every tutorial in the tutorials folder.

The slideshow runs in the browser (`Resources/Public/JavaScript/tls.js`), so pages stay cacheable. Scores are not
saved yet, and the correct answers are in the page's HTML.

## TYPO3 Extension Repository (TER)

`ext_emconf.php` holds the TER metadata (version 1.0.0, TYPO3 13.4-14). The upload zip is the extension's files at the
top level, named `tutor_learn_succeed_<version>.zip`:

    git archive --format=zip -o tutor_learn_succeed_1.0.0.zip HEAD
