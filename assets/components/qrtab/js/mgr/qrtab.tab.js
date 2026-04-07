/**
 * QR Tab - Manager Tab UI
 *
 * Injects a "QR Code" tab into the MODX resource editor panel.
 * Requests server-side QR generation via chillerlan/php-qrcode.
 *
 * @package qrtab
 */
(function () {
    'use strict';

    var QRTab = window.QRTab || {};
    window.QRTab = QRTab;

    /* Wait for the resource panel to be ready */
    MODx.on('ready', function () {
        var tabs = Ext.getCmp('modx-resource-tabs');
        if (!tabs) return;

        var config = QRTab.config || {};
        if (!config.liveUrl) return;

        var tabPanel = new Ext.Panel({
            title: _('qrtab.tab_title') || 'QR Code',
            id: 'qrtab-tab-panel',
            cls: 'qrtab-container',
            bodyStyle: 'padding: 20px;',
            listeners: {
                activate: function () {
                    QRTab.requestGenerate();
                }
            },
            html: QRTab.buildTabHTML()
        });

        tabs.add(tabPanel);
        tabs.doLayout();
    });

    /* ===================================================================
     * Build the static HTML skeleton for the tab
     * =================================================================== */
    QRTab.buildTabHTML = function () {
        return '<div id="qrtab-wrapper" style="text-align:center; max-width:500px; margin:0 auto;">'
            + '<div id="qrtab-status" style="padding:10px 0; font-size:13px; color:#555;"></div>'
            + '<div id="qrtab-display" style="display:inline-block; margin:10px auto; border:1px solid #ddd; padding:10px; background:#fff;"></div>'
            + '<div id="qrtab-url" style="margin:15px 0; padding:10px; background:#f5f5f5; border:1px solid #ddd; '
            + 'border-radius:3px; word-break:break-all; font-family:monospace; font-size:12px; color:#333;"></div>'
            + '<div id="qrtab-actions" style="margin:15px 0; display:none;">'
            + '  <button id="qrtab-btn-svg" type="button" class="x-btn" style="margin:0 5px; padding:6px 16px; '
            + 'cursor:pointer; background:#4CAF50; color:#fff; border:none; border-radius:3px; font-size:13px;">'
            + (_('qrtab.download_svg') || 'Download SVG') + '</button>'
            + '  <button id="qrtab-btn-png" type="button" class="x-btn" style="margin:0 5px; padding:6px 16px; '
            + 'cursor:pointer; background:#2196F3; color:#fff; border:none; border-radius:3px; font-size:13px;">'
            + (_('qrtab.download_png') || 'Download PNG') + '</button>'
            + '  <button id="qrtab-btn-regenerate" type="button" class="x-btn" style="margin:0 5px; padding:6px 16px; '
            + 'cursor:pointer; background:#FF9800; color:#fff; border:none; border-radius:3px; font-size:13px;">'
            + (_('qrtab.regenerate') || 'Regenerate') + '</button>'
            + '</div>'
            + '</div>';
    };

    /* ===================================================================
     * Request server-side QR code generation
     * =================================================================== */
    QRTab.requestGenerate = function (force) {
        var config = QRTab.config || {};
        if (!config.connectorUrl || !config.resourceId) {
            QRTab.setStatus(_('qrtab.no_url') || 'No URL available.', true);
            return;
        }

        QRTab.setStatus(_('qrtab.generating') || 'Generating QR Code...', false);

        var params = {
            action: 'mgr/generate',
            resource_id: config.resourceId
        };
        if (force) {
            params.force = 1;
        }

        MODx.Ajax.request({
            url: config.connectorUrl,
            params: params,
            listeners: {
                success: {
                    fn: function (r) {
                        var data = r.object || r.data || {};

                        /* Display SVG inline */
                        if (data.svg_content) {
                            var display = document.getElementById('qrtab-display');
                            if (display) {
                                display.innerHTML = data.svg_content;
                                var svgEl = display.querySelector('svg');
                                if (svgEl) {
                                    var displaySize = Math.min(config.qrSize || 300, 400);
                                    svgEl.removeAttribute('width');
                                    svgEl.removeAttribute('height');
                                    svgEl.style.width = displaySize + 'px';
                                    svgEl.style.height = displaySize + 'px';
                                }
                            }
                        }

                        /* Show URL */
                        var urlEl = document.getElementById('qrtab-url');
                        if (urlEl) urlEl.textContent = config.liveUrl;

                        /* Store URLs for download buttons */
                        QRTab._svgUrl = data.svg_url || '';
                        QRTab._pngUrl = data.png_url || '';

                        /* Show buttons */
                        var actions = document.getElementById('qrtab-actions');
                        if (actions) actions.style.display = 'block';

                        QRTab.bindButtons();
                        QRTab.setStatus('', false);
                    }
                },
                failure: {
                    fn: function (r) {
                        var msg = (r && r.message) ? r.message : (_('qrtab.error') || 'Error generating QR code.');
                        QRTab.setStatus(msg, true);
                    }
                }
            }
        });
    };

    /* ===================================================================
     * Button handlers
     * =================================================================== */
    QRTab.bindButtons = function () {
        var svgBtn = document.getElementById('qrtab-btn-svg');
        var pngBtn = document.getElementById('qrtab-btn-png');
        var regenBtn = document.getElementById('qrtab-btn-regenerate');

        if (svgBtn && !svgBtn._qrtabBound) {
            svgBtn._qrtabBound = true;
            svgBtn.addEventListener('click', function () {
                if (QRTab._svgUrl) window.open(QRTab._svgUrl, '_blank');
            });
        }

        if (pngBtn && !pngBtn._qrtabBound) {
            pngBtn._qrtabBound = true;
            pngBtn.addEventListener('click', function () {
                if (QRTab._pngUrl) window.open(QRTab._pngUrl, '_blank');
            });
        }

        if (regenBtn && !regenBtn._qrtabBound) {
            regenBtn._qrtabBound = true;
            regenBtn.addEventListener('click', function () {
                QRTab.requestGenerate(true);
            });
        }
    };

    /* ===================================================================
     * Status display
     * =================================================================== */
    QRTab.setStatus = function (msg, isError) {
        var el = document.getElementById('qrtab-status');
        if (!el) return;
        el.textContent = msg;
        el.style.color = isError ? '#d32f2f' : '#555';
    };

})();
