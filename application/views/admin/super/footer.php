<?php
/**
 * Footer view - RESTORED SIMPLE VERSION FOR UNSTIM
 */

$systemInfos = [
    gT('LimeSurvey version') => Yii::app()->getConfig('versionnumber'),
    gT('LimeSurvey build') => Yii::app()->getConfig('buildnumber') == '' ? 'github' : Yii::app()->getConfig('buildnumber'),
    gT('Operating system') => php_uname(),
    gT('PHP version') => phpversion(),
    gT('Web server name') => $_SERVER['SERVER_NAME'],
    gT('Web server software') => $_SERVER['SERVER_SOFTWARE'],
    gT('Web server info') => $_SERVER['SERVER_SIGNATURE'] ?? $_SERVER['SERVER_PROTOCOL']
];

try {
    $systemInfos[gT('Database driver')] = Yii::app()->db->driverName;
} catch (Exception $ex) {
    $systemInfos[gT('Database driver')] = $ex->getMessage();
}

foreach ($systemInfos as $key => $systemInfo) {
    if (is_array($systemInfo)) {
        $systemInfos[$key] = json_encode($systemInfo, JSON_PRETTY_PRINT);
    }
}
$questionEditor = $questionEditor ?? false;
?>

<style>
    /* Simplification du footer selon l'image du client */
    .unstim-footer-simple {
        background-color: #1e2d3d !important; /* Retour à l'ancienne couleur */
        color: #fff !important;
        padding: 2.5rem 0;
        text-align: center;
        width: 100%;
    }
    .unstim-footer-simple p {
        margin-bottom: 0.5rem;
        font-weight: 600;
        font-size: 1rem;
        color: #fff !important;
    }
    .unstim-footer-simple .copyright-text {
        color: #bdc3c7 !important;
        font-size: 0.85rem;
    }
    .unstim-footer-simple .version-tag {
        color: #14AE5C !important;
        font-size: 0.9rem;
        font-weight: bold;
    }
</style>

<footer class="unstim-footer-simple">
    <div class="container">
        <p>UNSTIM - Université Nationale des Sciences, Technologies, Ingénierie et Mathématiques</p>
        
        <div class="d-flex justify-content-center align-items-center position-relative mt-4">
             <span class="copyright-text">© 2026 UNSTIM - Tous droits réservés</span>
             <!-- <span class="version-tag" style="position: absolute; right: 15px;">Version 6.16.5+260127</span> -->
        </div>
    </div>
    <?php $this->renderPartial('/admin/super/help_button_dropup', ['questionEditor' => $questionEditor]); ?>
</footer>

<!-- ÉLÉMENTS TECHNIQUES OBLIGATOIRES POUR ÉVITER LE BLOCAGE -->
<div id="bottomScripts"><###end###></div>
<div id="modalSystemInformation" class="modal fade" role="dialog"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title"><?php eT("System information"); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><ul class="list-group"><?php foreach ($systemInfos as $name => $systemInfo) { ?><li class="list-group-item"><b><?php echo $name ?></b>: <?php echo $systemInfo ?></li><?php } ?></ul></div></div></div></div>
<div id="confirmation-modal" class="modal fade" role="dialog"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title"><?php eT("Confirm"); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><p class='modal-body-text'><?php eT("Are you sure?"); ?></p></div><div class="modal-footer modal-footer-yes-no"><button type="button" class="btn btn-cancel" data-bs-dismiss="modal"><?php eT("Cancel"); ?></button><a id="actionBtn" class="btn btn-ok"></a></div></div></div></div>
<div id="error-modal" class="modal fade" role="dialog"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title"><?php eT("Error"); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><p class='modal-body-text'><?php eT("An error occurred."); ?></p></div></div></div></div>
<div id="success-modal" class="modal fade" role="dialog"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title"><?php eT("Success"); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><p class='modal-body-text'></p></div></div></div></div>
<div id="ajax-helper-modal" class="modal fade" role="dialog"><div class="modal-dialog"><div class="modal-content"></div></div></div>
<?php $this->renderPartial('/admin/htmleditor/modal_editor_partial'); ?>
</body>
</html>
