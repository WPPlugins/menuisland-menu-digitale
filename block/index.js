(function (blocks, element, blockEditor, components, i18n) {
    var el = element.createElement;
    var __ = i18n.__;
    var InspectorControls = blockEditor.InspectorControls;
    var useBlockProps = blockEditor.useBlockProps;
    var PanelBody = components.PanelBody;
    var TextControl = components.TextControl;
    var SelectControl = components.SelectControl;
    var RangeControl = components.RangeControl;

    blocks.registerBlockType("menuisland/menu-digitale", {
        edit: function (props) {
            var attrs = props.attributes;
            var setAttributes = props.setAttributes;
            var blockProps = useBlockProps({
                style: {
                    border: "1px solid #e2e8f0",
                    borderRadius: "16px",
                    padding: "24px",
                    background: "#faf7f2",
                    textAlign: "center",
                    fontFamily: "system-ui, -apple-system, sans-serif",
                },
            });

            var sourceLabel = attrs.menuSource
                ? attrs.menuSource
                : __("Impostazione globale (Impostazioni → MenuIsland)", "menuisland-menu-digitale");

            return el(
                element.Fragment,
                null,
                el(
                    InspectorControls,
                    null,
                    el(
                        PanelBody,
                        {
                            title: __("Impostazioni MenuIsland", "menuisland-menu-digitale"),
                            initialOpen: true,
                        },
                        el(TextControl, {
                            label: __("Sottodominio o URL (opzionale)", "menuisland-menu-digitale"),
                            help: __("Lascia vuoto per usare il menù configurato in Impostazioni → MenuIsland.", "menuisland-menu-digitale"),
                            value: attrs.menuSource || "",
                            placeholder: "trattoria-bella-vista",
                            onChange: function (val) {
                                setAttributes({ menuSource: val });
                            },
                        }),
                        el(SelectControl, {
                            label: __("Modalità di visualizzazione", "menuisland-menu-digitale"),
                            value: attrs.displayMode || "embed",
                            options: [
                                { label: __("Menù incorporato (Embed responsivo)", "menuisland-menu-digitale"), value: "embed" },
                                { label: __("Card CTA con pulsante", "menuisland-menu-digitale"), value: "card" },
                            ],
                            onChange: function (val) {
                                setAttributes({ displayMode: val });
                            },
                        }),
                        attrs.displayMode !== "card"
                            ? el(RangeControl, {
                                  label: __("Altezza Embed (px)", "menuisland-menu-digitale"),
                                  value: attrs.embedHeight || 820,
                                  min: 420,
                                  max: 1600,
                                  step: 20,
                                  onChange: function (val) {
                                      setAttributes({ embedHeight: val });
                                  },
                              })
                            : null,
                        el(TextControl, {
                            label: __("Titolo personalizzato (opzionale)", "menuisland-menu-digitale"),
                            value: attrs.cardTitle || "",
                            placeholder: "Consulta il nostro Menù Digitale",
                            onChange: function (val) {
                                setAttributes({ cardTitle: val });
                            },
                        }),
                        el(TextControl, {
                            label: __("Testo pulsante (opzionale)", "menuisland-menu-digitale"),
                            value: attrs.buttonText || "",
                            placeholder: "Guarda il Menù",
                            onChange: function (val) {
                                setAttributes({ buttonText: val });
                            },
                        })
                    )
                ),
                el(
                    "div",
                    blockProps,
                    el(
                        "div",
                        {
                            style: {
                                display: "inline-block",
                                fontSize: "11px",
                                fontWeight: 700,
                                textTransform: "uppercase",
                                letterSpacing: "0.08em",
                                color: "#9d4300",
                                background: "#fff7ed",
                                border: "1px solid #fed7aa",
                                borderRadius: "999px",
                                padding: "4px 12px",
                                marginBottom: "10px",
                            },
                        },
                        "MenuIsland"
                    ),
                    el(
                        "h4",
                        { style: { margin: "4px 0 8px", fontSize: "18px", color: "#1c1917" } },
                        attrs.cardTitle || __("Menù Digitale Interattivo", "menuisland-menu-digitale")
                    ),
                    el(
                        "p",
                        { style: { margin: "0 0 6px", fontSize: "13px", color: "#57534e" } },
                        __("Modalità: ", "menuisland-menu-digitale") +
                            (attrs.displayMode === "card" ? "Card CTA" : "Embed responsivo (" + (attrs.embedHeight || 820) + "px)")
                    ),
                    el(
                        "p",
                        { style: { margin: 0, fontSize: "12px", color: "#78716c" } },
                        __("Sorgente: ", "menuisland-menu-digitale") + sourceLabel
                    )
                )
            );
        },
        save: function () {
            // Dynamic block rendered server-side in PHP.
            return null;
        },
    });
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n);
