<?php

class DeactivateController {
    public function desactivar($id) {
        return !empty($id);
    }
}