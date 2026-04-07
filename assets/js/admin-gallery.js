(function ($) {
  "use strict";

  const parseIds = (value) =>
    (value || "")
      .split(",")
      .map((item) => Number.parseInt(item.trim(), 10))
      .filter((id) => Number.isInteger(id) && id > 0);

  const renderPreview = ($container, attachments) => {
    $container.empty();

    attachments.forEach((attachment) => {
      const thumb =
        (attachment.sizes && attachment.sizes.thumbnail && attachment.sizes.thumbnail.url) ||
        attachment.url;

      if (!thumb) {
        return;
      }

      const card = $(
        '<div style="position:relative;border:1px solid #ddd;border-radius:6px;overflow:hidden;background:#fff;"></div>'
      );
      const image = $('<img alt="" style="width:100%;height:90px;object-fit:cover;display:block;">');
      image.attr("src", thumb);
      card.append(image);
      $container.append(card);
    });
  };

  const loadAttachmentsByIds = (ids, callback) => {
    if (!ids.length) {
      callback([]);
      return;
    }

    const requests = ids.map(
      (id) =>
        new Promise((resolve) => {
          const attachment = wp.media.attachment(id);
          const request = attachment.fetch();

          if (request && typeof request.then === "function") {
            request.then(
              () => resolve(attachment.toJSON()),
              () => resolve(null)
            );
            return;
          }

          resolve(null);
        })
    );

    Promise.all(requests).then((items) => {
      callback(items.filter(Boolean));
    });
  };

  $(function () {
    $(".rotec-gallery-picker").each(function () {
      const $picker = $(this);
      const inputId = String($picker.data("target-input") || "");
      const $input = inputId ? $("#" + inputId) : $();
      const $preview = $picker.find(".rotec-gallery-preview");

      if (!$input.length || !$preview.length || typeof wp === "undefined" || !wp.media) {
        return;
      }

      let frame = null;

      const hydratePreview = () => {
        const ids = parseIds($input.val());
        loadAttachmentsByIds(ids, (attachments) => renderPreview($preview, attachments));
      };

      $picker.on("click", ".rotec-gallery-select", function (event) {
        event.preventDefault();

        if (!frame) {
          frame = wp.media({
            title: "Seleccionar imagenes",
            button: {
              text: "Usar imagenes",
            },
            library: {
              type: "image",
            },
            multiple: true,
          });

          frame.on("open", () => {
            const selection = frame.state().get("selection");
            const ids = parseIds($input.val());

            selection.reset();
            ids.forEach((id) => {
              const attachment = wp.media.attachment(id);
              attachment.fetch();
              selection.add(attachment);
            });
          });

          frame.on("select", () => {
            const selection = frame.state().get("selection");
            const attachments = selection.toJSON();
            const ids = attachments.map((item) => item.id).filter((id) => Number.isInteger(id));

            $input.val(ids.join(","));
            renderPreview($preview, attachments);
          });
        }

        frame.open();
      });

      $picker.on("click", ".rotec-gallery-clear", function (event) {
        event.preventDefault();
        $input.val("");
        $preview.empty();
      });

      hydratePreview();
    });
  });
})(jQuery);
