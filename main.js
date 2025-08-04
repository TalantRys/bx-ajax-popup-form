/**
 * init ajax buttons Fancybox
 */
$("[data-fancybox-ajax]").fancybox({
  hideScrollbar: true,
  touch: false,
  /**
   * restart scripts from components
   */
  afterLoad: (fancybox, slide) => {
    let content = slide.$content;
    const scripts = content[0].querySelectorAll('script');

    if (scripts)
      scripts.forEach(function (elem) {
        let script = document.createElement('script');
        if (elem.src) {
          script.src = elem.src
          script.async = true
          script.onload = function () {
            console.log('Script loaded:', script.src);
          };
        } else {
          script.text = elem.text;
        }
        elem.remove();
        content[0].appendChild(script);
      });
  }
});