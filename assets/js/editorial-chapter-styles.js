/* Show native style choices for the selected editorial chapter Group. */
(function (blocks, data, i18n) {
  const choices = {
    portrait: [
      ['alice-theme-image-left', 'Image left'],
      ['alice-theme-image-right', 'Image right'],
    ],
    opening: [
      ['alice-theme-heading-left', 'Heading left'],
      ['alice-theme-heading-right', 'Heading right'],
    ],
  };

  let activeChapter = '';

  function updateChapterStyles() {
    const block = data.select('core/block-editor').getSelectedBlock();
    const classes = block && block.name === 'core/group'
      ? (block.attributes.className || '').split(/\s+/)
      : [];
    const chapter = classes.includes('editorial-story--perspective') ? 'portrait'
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
        blocks.registerBlockStyle('core/group', {
          name,
          label: i18n.__(label, 'alice-theme'),
        });
      });
    }
  }

  data.subscribe(updateChapterStyles);
  updateChapterStyles();
})(wp.blocks, wp.data, wp.i18n);
