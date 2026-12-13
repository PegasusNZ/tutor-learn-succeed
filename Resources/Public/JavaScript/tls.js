/**
 * Tutor-learn-succeed slideshow.
 * Shows one step at a time; a step with a question shows its answers after Continue.
 * An intro card with the tutorial's details and a Start button comes first.
 * Back returns from a question to its lesson, from a lesson to the previous step, and from step 1 to the intro.
 * The spacebar works like Start / Continue. Audio on a step plays when the step opens, and the show moves on
 * (to the step's question, or the next step) when the audio ends.
 * At the end it lists each answer as correct or wrong and, below the target, asks the user to start again.
 */
(function () {
  'use strict';

  function format(text, values) {
    return String(text).replace(/%(\d)\$s|%s/g, function (match, position) {
      return position ? values[position - 1] : values.shift();
    });
  }

  function stopMedia(element) {
    element.querySelectorAll('video, audio').forEach(function (media) { media.pause(); });
    element.querySelectorAll('iframe').forEach(function (frame) {
      // Reloading an embedded YouTube/Vimeo player stops it.
      var src = frame.getAttribute('src');
      if (src) { frame.setAttribute('src', src); }
    });
  }

  function init(root) {
    var steps = Array.prototype.slice.call(root.querySelectorAll('.tls-step'));
    var end = root.querySelector('.tls-end');
    var intro = root.querySelector('.tls-intro');
    var header = root.querySelector('.tls-header');
    var progress = root.querySelector('.tls-progress');
    var progressText = root.querySelector('.tls-progress-text');
    var progressBar = root.querySelector('.tls-progress-bar span');
    var target = parseInt(root.dataset.target || '0', 10);
    var current = 0;
    // Answers keyed by step number, so going back and answering again replaces the old answer.
    var answers = {};

    if (!steps.length) { return; }
    root.classList.add('tls-js');

    function scrollToTop() {
      var top = root.getBoundingClientRect().top;
      if (top < 0) { root.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    }

    function showIntro() {
      steps.forEach(function (step) { stopMedia(step); step.hidden = true; });
      end.hidden = true;
      header.hidden = true;
      progress.hidden = true;
      intro.hidden = false;
      scrollToTop();
    }

    function show(index) {
      intro.hidden = true;
      header.hidden = false;
      progress.hidden = false;
      steps.forEach(function (step, i) {
        if (!step.hidden && i !== index) { stopMedia(step); }
        step.hidden = i !== index;
      });
      end.hidden = true;
      var step = steps[index];
      step.querySelector('.tls-content').hidden = false;
      var question = step.querySelector('.tls-question');
      if (question) { question.hidden = true; }
      current = index;
      progressText.textContent = format(root.dataset.textStep, [index + 1, steps.length]);
      progressBar.style.width = Math.round(index / steps.length * 100) + '%';
      scrollToTop();
      revealVideo(step);
      playAudio(step);
      playVideo(step);
    }

    /** Videos marked "Autoplay" start when their step opens, with sound (TYPO3 itself would mute them). */
    function playVideo(step) {
      var holder = step.querySelector('.tls-media[data-autoplay="1"]');
      var video = holder && holder.querySelector('video');
      if (!video) { return; }
      video.muted = false;
      video.currentTime = 0;
      var playing = video.play();
      if (playing && playing.catch) { playing.catch(function () {}); }
    }

    /** If a step's video would run off the bottom of the screen, scroll the tutorial to the top. */
    function revealVideo(step) {
      var video = step.querySelector('.tls-media video, .tls-media iframe');
      if (video && video.getBoundingClientRect().bottom > window.innerHeight && !isFullscreen()) {
        root.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }

    function playAudio(step) {
      var audio = step.querySelector('.tls-media audio');
      if (!audio) { return; }
      audio.currentTime = 0;
      var playing = audio.play();
      // Browsers may refuse to start audio by themselves; the visitor can still press play.
      if (playing && playing.catch) { playing.catch(function () {}); }
    }

    /** Continue: from a lesson to its question, otherwise to the next step. */
    function advance() {
      var step = steps[current];
      var question = step.querySelector('.tls-question');
      if (question && question.hidden) {
        stopMedia(step);
        step.querySelector('.tls-content').hidden = true;
        question.hidden = false;
        scrollToTop();
      } else {
        next();
      }
    }

    /** Where the tutorial is now: 'intro', 'lesson', 'question' or 'end'. */
    function screen() {
      if (!intro.hidden) { return 'intro'; }
      if (!end.hidden) { return 'end'; }
      var question = steps[current].querySelector('.tls-question');
      return question && !question.hidden ? 'question' : 'lesson';
    }

    steps.forEach(function (step, i) {
      step.querySelectorAll('.tls-media audio').forEach(function (audio) {
        audio.addEventListener('ended', function () {
          if (i === current && screen() === 'lesson') { advance(); }
        });
      });
    });

    function next() {
      if (current + 1 < steps.length) {
        show(current + 1);
      } else {
        finish();
      }
    }

    function finish() {
      steps.forEach(function (step) { stopMedia(step); step.hidden = true; });
      progressText.textContent = '';
      progressBar.style.width = '100%';

      var given = steps.map(function (step, i) { return answers[i]; }).filter(Boolean);
      var score = given.filter(function (a) { return a.correct; }).length;
      var list = end.querySelector('.tls-results');
      list.innerHTML = '';
      given.forEach(function (a) {
        var item = document.createElement('li');
        item.className = a.correct ? 'tls-result-correct' : 'tls-result-wrong';
        var mark = document.createElement('strong');
        mark.textContent = a.correct ? root.dataset.textCorrect : root.dataset.textWrong;
        var question = document.createElement('span');
        question.className = 'tls-result-question';
        question.textContent = a.question;
        var chosen = document.createElement('span');
        chosen.className = 'tls-result-answer';
        chosen.textContent = a.answer;
        item.append(mark, ' ', question, chosen);
        list.appendChild(item);
      });

      var scoreText = end.querySelector('.tls-score');
      scoreText.hidden = given.length === 0;
      scoreText.textContent = format(root.dataset.textScore, [score, given.length]);

      var passed = target <= 0 || score >= target;
      end.querySelector('.tls-pass').hidden = !passed;
      end.querySelector('.tls-fail').hidden = passed;
      end.classList.toggle('tls-failed', !passed);
      end.hidden = false;
      scrollToTop();
    }

    // Full screen: the browser's own full-screen mode where it exists (not on iPhone),
    // otherwise the tutorial is stretched over the whole window.
    var fullscreenButton = root.querySelector('[data-action=fullscreen]');
    var nativeFullscreen = !!(root.requestFullscreen || root.webkitRequestFullscreen);
    function fullscreenElement() { return document.fullscreenElement || document.webkitFullscreenElement; }
    function isFullscreen() { return fullscreenElement() === root || root.classList.contains('tls-fullscreen'); }
    function updateFullscreenButton() {
      var on = isFullscreen();
      root.classList.toggle('tls-is-fullscreen', on);
      fullscreenButton.setAttribute('aria-pressed', on ? 'true' : 'false');
      fullscreenButton.querySelector('.tls-fullscreen-label').textContent = on ? fullscreenButton.dataset.textExit : fullscreenButton.dataset.textEnter;
    }
    function toggleFullscreen() {
      if (nativeFullscreen) {
        if (fullscreenElement() === root) {
          (document.exitFullscreen || document.webkitExitFullscreen).call(document);
        } else {
          (root.requestFullscreen || root.webkitRequestFullscreen).call(root);
        }
      } else {
        root.classList.toggle('tls-fullscreen');
        document.documentElement.classList.toggle('tls-noscroll', root.classList.contains('tls-fullscreen'));
        updateFullscreenButton();
      }
    }
    if (fullscreenButton) {
      fullscreenButton.hidden = false;
      document.addEventListener('fullscreenchange', updateFullscreenButton);
      document.addEventListener('webkitfullscreenchange', updateFullscreenButton);
      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && root.classList.contains('tls-fullscreen')) { toggleFullscreen(); }
      });
    }

    root.addEventListener('click', function (event) {
      var button = event.target.closest('button');
      if (!button || !root.contains(button)) { return; }
      activeRoot = root;
      if (button.dataset.action === 'fullscreen') { toggleFullscreen(); return; }
      var step = steps[current];

      if (button.dataset.action === 'start') {
        answers = {};
        show(0);
      } else if (button.dataset.action === 'continue') {
        advance();
      } else if (button.dataset.action === 'back') {
        var open = step.querySelector('.tls-question');
        if (open && !open.hidden) {
          // From a question back to the lesson it belongs to.
          open.hidden = true;
          step.querySelector('.tls-content').hidden = false;
          scrollToTop();
        } else if (current > 0) {
          show(current - 1);
        } else {
          showIntro();
        }
      } else if (button.dataset.answer) {
        answers[current] = {
          question: step.querySelector('.tls-question-text').textContent.trim(),
          answer: button.textContent.trim(),
          correct: button.dataset.answer === step.dataset.correct
        };
        next();
      } else if (button.dataset.action === 'restart') {
        answers = {};
        show(0);
      }
    });

    // Spacebar = Start / Continue, for the tutorial the visitor last used (or the one in view).
    document.addEventListener('keydown', function (event) {
      if (event.key !== ' ' && event.code !== 'Space') { return; }
      if (event.ctrlKey || event.metaKey || event.altKey || event.repeat) { return; }
      // A focused button, field or player keeps its own spacebar behaviour.
      if (event.target.closest && event.target.closest('button, a, input, textarea, select, video, audio, [contenteditable]')) { return; }
      if (activeRoot ? activeRoot !== root : firstInView() !== root) { return; }
      var where = screen();
      if (where === 'intro') {
        event.preventDefault();
        answers = {};
        show(0);
      } else if (where === 'lesson') {
        event.preventDefault();
        advance();
      }
    });

    showIntro();
  }

  var activeRoot = null;

  function firstInView() {
    return Array.prototype.find.call(document.querySelectorAll('[data-tls]'), function (element) {
      var box = element.getBoundingClientRect();
      return box.bottom > 0 && box.top < window.innerHeight;
    });
  }

  function start() {
    document.querySelectorAll('[data-tls]').forEach(init);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start);
  } else {
    start();
  }
})();
