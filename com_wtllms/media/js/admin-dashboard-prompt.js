/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

document.addEventListener('DOMContentLoaded', () => {
  const copyButtons = document.querySelectorAll('[data-wtllms-copy-prompt]');

  const copyWithFallback = (text) => {
    const textarea = document.createElement('textarea');

    textarea.value = text;
    textarea.setAttribute('readonly', 'readonly');
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();

    try {
      return document.execCommand('copy');
    } finally {
      document.body.removeChild(textarea);
    }
  };

  const writeClipboard = async (text) => {
    if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
      await navigator.clipboard.writeText(text);
      return true;
    }

    return copyWithFallback(text);
  };

  copyButtons.forEach((button) => {
    const label = button.querySelector('[data-copy-label]');
    const originalLabel = label ? label.textContent : button.textContent;

    button.addEventListener('click', async () => {
      const targetId = button.getAttribute('data-copy-target');
      const target = targetId ? document.getElementById(targetId) : null;

      if (!target) {
        return;
      }

      try {
        const copied = await writeClipboard(target.textContent || '');
        const nextLabel = copied
          ? button.getAttribute('data-copy-done-label')
          : button.getAttribute('data-copy-failed-label');

        if (label && nextLabel) {
          label.textContent = nextLabel;
        }
      } catch (error) {
        const failedLabel = button.getAttribute('data-copy-failed-label');

        if (label && failedLabel) {
          label.textContent = failedLabel;
        }
      }

      window.setTimeout(() => {
        if (label) {
          label.textContent = originalLabel;
        }
      }, 2000);
    });
  });
});
