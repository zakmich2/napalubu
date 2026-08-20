<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App\Service;

use App\Repository\NaPalubuUploadedFileRepository;
use Symfony\Component\Filesystem\Filesystem;

/**
 * Description of NaPalubuBoatService
 *
 * @author Dell
 */
class NaPalubuBoatService {

    private NaPalubuUploadedFileRepository $rep;
    private Filesystem $fs;

    public function __construct(NaPalubuUploadedFileRepository $rep, Filesystem $fs) {
        $this->rep = $rep;
        $this->fs = $fs;
    }

    public function getBoatImages(\App\Entity\NaPalubuBoat $boat): array {
        $directory = 'images/boats/' . $boat->getId();
        if (!is_dir($directory)) {
            mkdir($directory);
        }
        $images = array_diff(scandir($directory), array('.', '..'));
        $images = $this->rep->getBoatImages($boat->getId());
        $imgs = array();
        foreach ($images as $img) {
            if ($this->fs->exists($img->getFilePath())) {
                $imgs[] = $img;
            }
        }
        return $imgs;
    }

    public function getLicenceTypeName(int $licenceTypeId): string {
        $name = '';
        switch ($licenceTypeId) {
            case \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_NO_LICENCE:
                $name = 'Pronájem možný bez kapitánského průkazu';
                break;

            case \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_LICENCE_VMP:
                $name = 'Průkaz vůdce malého plavidla (VMP) kategorie M';
                break;
            default :
                $name = 'Pronájem možný bez kapitánského průkazu';
                break;
        }
        return $name;
    }

}
