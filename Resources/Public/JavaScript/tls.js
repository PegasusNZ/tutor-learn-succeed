/**
 * Tutor-learn-succeed slideshow.
 * Shows one step at a time; a step with a question shows its answers after Continue.
 * An intro card with the tutorial's details and a Start button comes first.
 * Back returns from a question to its lesson, from a lesson to the previous step, and from step 1 to the intro.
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
    }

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
      if (button.dataset.action === 'fullscreen') { toggleFullscreen(); return; }
      var step = steps[current];

      if (button.dataset.action === 'start') {
        answers = {};
        show(0);
      } else if (button.dataset.action === 'continue') {
        var question = step.querySelector('.tls-question');
        if (question && question.hidden) {
          stopMedia(step);
          step.querySelector('.tls-content').hidden = true;
          question.hidden = false;
          scrollToTop();
          var first = question.querySelector('.tls-answer');
          if (first) { first.focus({ preventScroll: true }); }
        } else {
          next();
        }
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

    showIntro();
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
