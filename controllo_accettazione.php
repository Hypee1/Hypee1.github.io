<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuovo Controllo in Accettazione</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #8B0000; /* Rosso scuro */
            --secondary-color: #6c757d; /* Grigio */
            --light-bg: #f8f9fa; /* Sfondo chiaro */
            --border-color: #dee2e6;
            --text-color: #212529;
            --success-color: #198754;
            --warning-color: #ffc107;
        }
        body {
            background-color: var(--light-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-color);
        }
        .main-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: 20px auto;
            max-width: 1100px;
            overflow: hidden;
            display: none; /* Nascosto di default */
        }
        .header-section {
            background-color: var(--primary-color);
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        .header-section h1 { font-size: 2.2rem; font-weight: 300; margin: 0; }
        .form-container { padding: 30px; }
        .section-card {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .section-header {
            background-color: #f7f7f7;
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
            border-radius: 10px 10px 0 0;
            display: flex;
            align-items: center;
        }
        .section-header h5 { margin: 0; color: var(--primary-color); font-weight: 600; }
        .section-header i { margin-right: 12px; font-size: 1.2rem; }
        .section-body { padding: 25px; }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid var(--border-color);
            padding: 10px 15px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(139, 0, 0, 0.2);
        }
        .form-label { font-weight: 600; color: #555; }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background-color: #a50000; border-color: #a50000; }
        .action-buttons {
            background: var(--light-bg);
            padding: 20px;
            border-radius: 0 0 15px 15px;
            text-align: center;
            border-top: 1px solid var(--border-color);
        }
        .optional-section { display: none; } /* Le sezioni opzionali sono nascoste */
        .fade-in { animation: fadeIn 0.5s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
    <div class="modal fade" id="sceltaControlliModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-tasks me-2"></i>Seleziona i Controlli da Eseguire</h5>
                </div>
                <div class="modal-body">
                    <p>Scegli quali sezioni includere nel modulo di controllo.</p>
                    <div class="form-check form-switch fs-5 mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="seleziona-aderenza">
                        <label class="form-check-label" for="seleziona-aderenza">Test Aderenza Vernice (Quadrettatura)</label>
                    </div>
                    <div class="form-check form-switch fs-5 mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="seleziona-vernice">
                        <label class="form-check-label" for="seleziona-vernice">Controllo Spessore Vernice</label>
                    </div>
                    <div class="form-check form-switch fs-5 mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="seleziona-misure">
                        <label class="form-check-label" for="seleziona-misure">Controlli Dimensionali Aggiuntivi</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="confermaSceltaBtn">Crea Modulo di Controllo</button>
                </div>
            </div>
        </div>
    </div>

    <div class="main-container" id="formWrapper">
        <div class="header-section">
            <h1><i class="fas fa-clipboard-check"></i> Controllo Accettazione</h1>
        </div>

        <div class="form-container">
            <form id="controlloForm" action="salva_controllo.php" method="post">

                <div class="section-card fade-in">
                    <div class="section-header"><h5><i class="fas fa-info-circle"></i> Informazioni Generali</h5></div>
                    <div class="section-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fornitore" class="form-label">Nome Fornitore</label>
                                <input type="text" class="form-control" id="fornitore" name="fornitore" required placeholder="Inserisci o seleziona un fornitore" list="fornitori-suggeriti">
                                <datalist id="fornitori-suggeriti"><option value="TecnoSteel"><option value="AlmoTecnica"><option value="Framor Power"><option value="Vicente Torns"><option value="CTP"><option value="KME"><option value="LTC"></option></datalist>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="documento" class="form-label">Documento di Riferimento</label>
                                <input type="text" class="form-control" id="documento" name="documento_riferimento" required placeholder="Numero documento/ordine">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="dataControllo" class="form-label">Data Controllo</label>
                                <input type="date" class="form-control" id="dataControllo" name="data_controllo" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="operatore" class="form-label">Operatore</label>
                                <input type="text" class="form-control" id="operatore" name="operatore" placeholder="Nome operatore">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="dettaglioMateriale" class="form-label">Dettaglio Materiale</label>
                            <input type="text" class="form-control" id="dettaglioMateriale" name="dettaglio_materiale" placeholder="Descrizione breve del materiale (es. Cassa trasformatore, Coperchio, ecc.)">
                        </div>
                    </div>
                </div>

                <div id="sezioneAderenza" class="section-card fade-in optional-section">
                    <div class="section-header"><h5><i class="fas fa-th-large"></i> Test Aderenza Vernice</h5></div>
                    <div class="section-body">
                        <div class="form-check form-switch p-0 d-flex align-items-center">
                            <input class="form-check-input ms-0 me-3" type="checkbox" role="switch" id="test_quadrettatura" name="test_quadrettatura" value="1" style="transform: scale(1.5);">
                            <label class="form-check-label fs-5" for="test_quadrettatura">Test quadrettatura ESEGUITO</label>
                        </div>
                    </div>
                </div>

                <div id="sezioneControlloVernice" class="section-card fade-in optional-section">
                    <div class="section-header"><h5><i class="fas fa-paint-roller"></i> Controllo Spessore Vernice (µm)</h5></div>
                    <div class="section-body">
                        <div class="mb-3">
                            <label class="form-label">Seleziona la parte da controllare:</label>
                            <div class="form-check"><input class="form-check-input" type="radio" name="vernice_tipo" id="verniceCoperchioRadio" value="coperchio"><label class="form-check-label" for="verniceCoperchioRadio">Coperchio</label></div>
                            <div class="form-check"><input class="form-check-input" type="radio" name="vernice_tipo" id="verniceCassaRadio" value="cassa"><label class="form-check-label" for="verniceCassaRadio">Cassa</label></div>
                            <div class="form-check"><input class="form-check-input" type="radio" name="vernice_tipo" id="verniceAltroRadio" value="altro"><label class="form-check-label" for="verniceAltroRadio">Altro</label></div>
                        </div>
                        <div id="campiVerniceSpecifica" class="mt-4"></div>
                    </div>
                </div>

                <div id="sezioneMisure" class="section-card fade-in optional-section">
                    <div class="section-header"><h5><i class="fas fa-ruler"></i> Controlli Dimensionali Aggiuntivi</h5></div>
                    <div class="section-body">
                        <div id="controlliPersonalizzati"></div>
                        <div class="text-center mt-3">
                            <button type="button" class="btn btn-outline-success" id="aggiungiControllo">
                                <i class="fas fa-plus"></i> Aggiungi Riga di Misura
                            </button>
                        </div>
                    </div>
                </div>

                <div class="section-card fade-in">
                    <div class="section-header"><h5><i class="fas fa-check-circle"></i> Risultato e Note Finali</h5></div>
                    <div class="section-body">
                        <div class="mb-3">
                            <label class="form-label">Conformità Generale</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="conformita" id="conforme" value="conforme" checked>
                                <label class="form-check-label" for="conforme"><strong>Conforme</strong></label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="conformita" id="nonConforme" value="non_conforme">
                                <label class="form-check-label" for="nonConforme"><strong>Non Conforme</strong></label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="note" class="form-label">Note e Osservazioni</label>
                            <textarea class="form-control" id="note" name="note" rows="4" placeholder="Inserisci note dettagliate sul controllo effettuato..."></textarea>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="controlliJson" name="controlliJson" value="">
            </form>
        </div>

        <div class="action-buttons">
            <button type="submit" form="controlloForm" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i> Salva Controllo</button>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Mostra il modale all'avvio
            var sceltaModal = new bootstrap.Modal(document.getElementById('sceltaControlliModal'));
            sceltaModal.show();

            // Logica per il pulsante di conferma nel modale
            $('#confermaSceltaBtn').click(function() {
                // Controlla le checkbox e mostra le sezioni corrispondenti
                if ($('#seleziona-aderenza').is(':checked')) {
                    $('#sezioneAderenza').show();
                }
                if ($('#seleziona-vernice').is(':checked')) {
                    $('#sezioneControlloVernice').show();
                }
                if ($('#seleziona-misure').is(':checked')) {
                    $('#sezioneMisure').show();
                }

                // Nasconde il modale e mostra il form
                sceltaModal.hide();
                $('#formWrapper').addClass('fade-in').show();
            });

            // --- IL RESTO DEL TUO JAVASCRIPT ESISTENTE ---
            // (Ho rimosso le parti già gestite dalla logica del modale)

            let contatoreControlli = 0;
            $('#dataControllo').val(new Date().toISOString().split('T')[0]);

            $('input[name="vernice_tipo"]').change(function() {
                const tipo = $(this).val();
                const container = $('#campiVerniceSpecifica');
                let html = '';
                // La tua logica per generare i campi vernice rimane invariata...
                if (tipo === 'coperchio') {
                    html = `<div class="row fade-in"><div class="col-md-6 mb-3"><label for="vernice_coperchio_rilevato" class="form-label">Valore minimo rilevato (µm)</label><input type="number" step="any" class="form-control" name="vernice_coperchio_rilevato" id="vernice_coperchio_rilevato" placeholder="Valore rilevato sul coperchio"></div><div class="col-md-6 mb-3"><label for="vernice_spec" class="form-label">Valore da specifica (µm)</label><input type="number" step="any" class="form-control" name="vernice_spec" id="vernice_spec" placeholder="Valore minimo richiesto"></div></div>`;
                } else if (tipo === 'cassa') {
                    html = `<p class="form-label fade-in">Valori minimi rilevati (µm):</p><div class="row fade-in"><div class="col-md-3 mb-3"><label for="vernice_cassa_wall_a" class="form-label small">1 Wall A</label><input type="number" step="any" class="form-control" name="vernice_cassa_wall_a" id="vernice_cassa_wall_a"></div><div class="col-md-3 mb-3"><label for="vernice_cassa_wall_b" class="form-label small">2 Wall B</label><input type="number" step="any" class="form-control" name="vernice_cassa_wall_b" id="vernice_cassa_wall_b"></div><div class="col-md-3 mb-3"><label for="vernice_cassa_wall_c" class="form-label small">3 Wall C</label><input type="number" step="any" class="form-control" name="vernice_cassa_wall_c" id="vernice_cassa_wall_c"></div><div class="col-md-3 mb-3"><label for="vernice_cassa_wall_d" class="form-label small">4 Wall D</label><input type="number" step="any" class="form-control" name="vernice_cassa_wall_d" id="vernice_cassa_wall_d"></div></div><div class="row fade-in"><div class="col-md-12 mb-3"><label for="vernice_spec" class="form-label">Valore da specifica (µm) - (Unico per tutti i punti)</label><input type="number" step="any" class="form-control" name="vernice_spec" id="vernice_spec" placeholder="Valore minimo richiesto"></div></div>`;
                } else if (tipo === 'altro') {
                    html = `<div class="row fade-in"><div class="col-md-4 mb-3"><label for="vernice_altro_nome" class="form-label">Specifica cosa</label><input type="text" class="form-control" name="vernice_altro_nome" id="vernice_altro_nome" placeholder="Es. Flangia superiore"></div><div class="col-md-4 mb-3"><label for="vernice_altro_rilevato" class="form-label">Valore minimo rilevato (µm)</label><input type="number" step="any" class="form-control" name="vernice_altro_rilevato" id="vernice_altro_rilevato"></div><div class="col-md-4 mb-3"><label for="vernice_spec" class="form-label">Valore da specifica (µm)</label><input type="number" step="any" class="form-control" name="vernice_spec" id="vernice_spec" placeholder="Valore minimo richiesto"></div></div>`;
                }
                container.html(html);
            });

            $('#aggiungiControllo').click(function() {
                const id = contatoreControlli++;
                const html = `<div class="custom-control-row border rounded p-3 mb-3 fade-in" id="controllo-custom-${id}"><div class="row align-items-center"><div class="col-md-3 mb-2"><label class="form-label small">Nome Controllo</label><input type="text" class="form-control" data-field="nome" placeholder="es. Spessore Rame"></div><div class="col-md-2 mb-2"><label class="form-label small">Valore Rilevato</label><input type="number" step="0.01" class="form-control" data-field="valore_rilevato" placeholder="0.00"></div><div class="col-md-2 mb-2"><label class="form-label small">Valore Teorico</label><input type="number" step="0.01" class="form-control" data-field="valore_teorico" placeholder="0.00"></div><div class="col-md-2 mb-2"><label class="form-label small">Tolleranza ±</label><input type="number" step="0.01" class="form-control" data-field="tolleranza" placeholder="0.00"></div><div class="col-md-2 mb-2"><label class="form-label small">Unità</label><select class="form-select" data-field="unita_misura"><option value="mm">mm</option><option value="cm">cm</option><option value="µm">µm</option></select></div><div class="col-md-1 mb-2 text-end"><label class="form-label small d-block">&nbsp;</label><button type="button" class="btn btn-sm btn-outline-danger" onclick="rimuoviCampo('controllo-custom-${id}')"><i class="fas fa-times"></i></button></div></div><div class="row mt-2"><div class="col-12"><div class="alert alert-secondary small mb-0" id="risultato-${id}"><i class="fas fa-info-circle"></i> Compila i campi per vedere il risultato.</div></div></div></div>`;
                $('#controlliPersonalizzati').append(html);
                $(`#controllo-custom-${id} input`).on('input', () => calcolaRisultato(id));
            });

            $('#controlloForm').submit(function() {
                const controlli = [];
                $('#controlliPersonalizzati .custom-control-row').each(function() {
                    const controllo = {};
                    $(this).find('[data-field]').each(function() {
                        const field = $(this).data('field');
                        controllo[field] = $(this).val();
                    });
                    if (controllo.nome) { controlli.push(controllo); }
                });
                $('#controlliJson').val(JSON.stringify(controlli));
            });
        });

        function calcolaRisultato(id) {
            // La tua funzione calcolaRisultato rimane invariata
            const container = $(`#controllo-custom-${id}`);
            const nomeControllo = (container.find('[data-field="nome"]').val() || '').toLowerCase();
            const valore = parseFloat(container.find('[data-field="valore_rilevato"]').val());
            const teorico = parseFloat(container.find('[data-field="valore_teorico"]').val());
            const tolleranza = parseFloat(container.find('[data-field="tolleranza"]').val());
            const risultatoDiv = $(`#risultato-${id}`);
            if (isNaN(valore) || isNaN(teorico) || isNaN(tolleranza)) {
                 risultatoDiv.removeClass('alert-success alert-danger').addClass('alert-secondary').html('<i class="fas fa-info-circle"></i> Compila i campi per vedere il risultato.');
                 return;
            }
            const differenza = valore - teorico;
            let isConforme;
            if (nomeControllo.includes('vernice')) {
                const limiteInferiore = teorico - tolleranza;
                isConforme = (valore >= limiteInferiore);
                if (isConforme) { risultatoDiv.removeClass('alert-secondary alert-danger').addClass('alert-success').html(`<i class="fas fa-check-circle"></i> <strong>CONFORME</strong>. Il valore non è inferiore a ${limiteInferiore.toFixed(2)}.`); } else { risultatoDiv.removeClass('alert-secondary alert-success').addClass('alert-danger').html(`<i class="fas fa-exclamation-triangle"></i> <strong>NON CONFORME</strong>. Il valore è inferiore al limite di ${limiteInferiore.toFixed(2)}.`); }
            } else {
                isConforme = (Math.abs(differenza) <= tolleranza);
                if (isConforme) { risultatoDiv.removeClass('alert-secondary alert-danger').addClass('alert-success').html(`<i class="fas fa-check-circle"></i> <strong>CONFORME</strong>. Differenza: ${differenza.toFixed(2)} (entro tolleranza ±${tolleranza.toFixed(2)})`); } else { risultatoDiv.removeClass('alert-secondary alert-success').addClass('alert-danger').html(`<i class="fas fa-exclamation-triangle"></i> <strong>NON CONFORME</strong>. Differenza: ${differenza.toFixed(2)} (oltre tolleranza ±${tolleranza.toFixed(2)})`); }
            }
        }
        function rimuoviCampo(elementId) { $(`#${elementId}`).fadeOut(300, function() { $(this).remove(); }); }
    </script>
</body>
</html>