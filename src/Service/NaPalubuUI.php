<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App\Service;

/**
 * Description of NaPalubuUI
 *
 * @author Dell
 */
class NaPalubuUI {

    public function ShowModalDialog($content, $show = true) {
        $html = '<div id="naPalubuModalDialog" class="modal fade modal-login" tabindex="-1" aria-labelledby="ModalLabel2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <img src="images/content/oval4.svg" class="modal-login-image-left">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div id="loginModal" class="naPalubuModalContent text-center">' . $content . '</div>
                <img src="images/content/oval2.svg" class="modal-login-image-right">
            </div>
        </div>
    </div>
</div>';
        if ($show) {
            $html .= '
<script type="text/javascript">var myModal = new bootstrap.Modal(document.getElementById("naPalubuModalDialog"), {keyboard: true}); myModal.show();</script>';
        }
        return $html;
    }

}
