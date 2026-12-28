/* Show native style choices for the selected editorial Group. */
(function (blocks, data, i18n) {
  const choices = {
    hero: [
      ['hero-overlay-top-left', i18n.__('Top left', 'linciel-theme')],
      ['hero-overlay-top-right', i18n.__('Top right', 'linciel-theme')],
      ['hero-overlay-center-left', i18n.__('Center left', 'linciel-theme')],
      ['hero-overlay-center-right', i18n.__('Center right', 'linciel-theme')],
      ['hero-overlay-bottom-left', i18n.__('Bottom left', 'linciel-theme')],
      ['hero-overlay-bottom-right', i18n.__('Bottom right', 'linciel-theme')],
    ],
    portrait: [
      ['linciel-theme-image-left', i18n.__('Image left', 'linciel-theme')],
      ['linciel-theme-image-right', i18n.__('Image right', 'linciel-theme')],
    ],
    opening: [
      ['linciel-theme-heading-left', i18n.__('Heading left', 'linciel-theme')],
      ['linciel-theme-heading-right', i18n.__('Heading right', 'linciel-theme')],
    ],
  };

  let activeChapter = '';

  function updateChapterStyles() {
    const block = data.select('core/block-editor').getSelectedBlock();
    const classes = block && block.name === 'core/group'
      ? (block.attributes.className || '').split(/\s+/)
      : [];
    const chapter = classes.includes('editorial-hero-image-gallery') ? 'hero'
      : classes.includes('editorial-story--perspective') ? 'portrait'
        : classes.includes('editorial-story--opening') ? 'opening' : '';

    if (chapter === activeChapter) {
      return;
    }

    const previousChapter = activeChapter;
    activeChapter = chapter;

    if (previousChapter) {
      choices[previousChapter].forEach(([name]) => {
        blocks.unregisterBlockStyle('core/group', name);
      });
    }

    if (chapter) {
      choices[chapter].forEach(([name, label]) => {
        blocks.registerBlockStyle('core/group', { name, label });
      });
    }
  }

  data.subscribe(updateChapterStyles);
  updateChapterStyles();
})(wp.blocks, wp.data, wp.i18n);
