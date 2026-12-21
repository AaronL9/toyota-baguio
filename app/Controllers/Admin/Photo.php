<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PhotoModel;
use CodeIgniter\HTTP\ResponseInterface;

class Photo extends BaseController
{
    public function index()
    {
        //
    }

    /**
     * Delete Variant Photo
     *
     * @param string|int $photo_no
     * @return void
     */
    public function delete($photo_no)
    {
        if (!$photo_no) {
            return redirect()->back();
        }

        $photoModel = model(PhotoModel::class);

        $photo = $photoModel->find($photo_no);
        $data = $this->request->getPost();

        if (empty($photo)) {
            return redirect()->to("/admin/vehicles/{$data['vehicle']}/{$data['variant']}/photos")->with('error', 'image not found');
        }

        // 1. Delete existing files with same base name (any extension)
        foreach (glob(FCPATH . "uploads/img/variants/{$photo->variant_filename}") as $existingFile) {
            unlink($existingFile);
        }

        // 2. Delete existing files with same base name (any extension)
        foreach (glob(FCPATH . "img/variants/{$photo->variant_filename}") as $existingFile) {
            unlink($existingFile);
        }

        $photoModel->delete($photo_no);

        return redirect()->to("/admin/vehicles/{$data['vehicle']}/{$data['variant']}/photos")->with('success', 'Image has been deleted successfully');
    }
}
