<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ColorModel;
use App\Models\PhotoModel;
use App\Models\VariantModel;
use App\Models\VehicleModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Validation\Validation;

class VariantPhoto extends AdminBaseController
{
    /**
     * List of variant photos
     * 
     * @param string|int $vehicle_no
     * @param string|int $variant_no
     * 
     * @return string
     */
    public function index($vehicle_no, $variant_no)
    {
        $this->addJsEntries('js/admin/photo-sort.js');

        $model = model(VariantModel::class);
        $vehicle = model(VehicleModel::class);

        $data['vehicle'] = $vehicle->find($vehicle_no);
        $data['variant'] = $model->find($variant_no);
        $data['photos'] = $model->getVariantPhotos($variant_no);

        return view('admin/variants/variant-photos', $data);
    }

    /**
     * View show form 
     *
     * 
     * @return void
     */
    public function new() {}

    /**
     * Upload photo
     *
     * @param string|int $id
     * @return void
     */
    public function create($id)
    {
        if (!$id) {
            return redirect()->to("/admin/variants");
        }

        // Validate Data
        $validationRule = [
            'userfile' => [
                'label' => 'Image File',
                'rules' => [
                    'uploaded[userfile]',
                    'is_image[userfile]',
                    'mime_in[userfile,image/jpg,image/jpeg,image/gif,image/png,image/webp]',
                    'max_size[userfile,5000]',
                ],
            ],
        ];

        if (!$this->validateData([], $validationRule)) {
            $msg = $this->validator->getError('userfile');

            if (empty($msg)) {
                $msg = $this->validator->getError('color_no');
            }

            return redirect()->back()->with("userfile_error", $msg);
        }

        $color_no = $this->request->getPost('color_no');
        $color_title = $this->request->getPost('color_title');
        $color_hex_value = $this->request->getPost('color_hex_value');

        // Check if user pick color in select and validate
        if (isset($color_no)) {
            $validationRule = [
                'color_no' => [
                    'label' => 'Color',
                    'rules' => 'required',
                ]
            ];

            if (!$this->validateData(['color_no' => $color_no], $validationRule)) {
                $msg = $this->validator->getError('color_no');

                return redirect()->back()->with("userfile_error", 'Please Select a color');
            }
        }

        // Check if User use the color picker and validate
        if (isset($color_title) && isset($color_hex_value)) {
            $validationRule = [
                'color_title' => [
                    'label' => 'Color Title',
                    'rules' => 'required|is_unique[colors.color_title]'
                ],
                'color_hex_value' => [
                    'label' => 'Hex Color',
                    'rules' => 'required|is_unique[colors.color_hex_value]'
                ]
            ];

            if (!$this->validateData(['color_title' => $color_title, 'color_hex_value' => $color_hex_value], $validationRule)) {
                $msg = $this->validator->getError('color_title');

                if (empty($msg)) {
                    $msg = $this->validator->getError('color_hex_value');
                }

                return redirect()->back()->with("userfile_error", $msg);
            }
        }

        $img = $this->request->getFile('userfile');

        // 1. Delete existing files with same base name (any extension)
        // foreach (glob(FCPATH . "img/variants/{$id}.*") as $existingFile) {
        //     unlink($existingFile);
        // }

        $photoModel = model(PhotoModel::class);
        $colorModel = model(ColorModel::class);

        if (!$img->hasMoved()) {
            $filetype = $img->getMimeType();
            $filename = "{$id}-{$img->getFilename()}.{$img->getExtension()}";
            $destDir = FCPATH . 'uploads/img/variants';
            $img->move($destDir, $filename, true);

            $fullPath = $destDir . DIRECTORY_SEPARATOR . $filename;

            try {
                db_connect()->transException(true)->transStart();

                $colorNo = $this->request->getPost('color_no');

                if (empty($colorNo)) {
                    $colorNo = $colorModel->insert([
                        'color_title' => $this->request->getPost('color_title'),
                        'color_hex_value' => $this->request->getPost('color_hex_value'),
                    ], true);
                }

                $photoModel->insert([
                    'variant_no' => $id,
                    'color_no' => $colorNo,
                    'variant_filename' => $filename,
                    'variant_filenameRaw' => $filename,
                    'variant_path' => 'uploads/img/variants',
                    'variant_fullPath' => $fullPath,
                    'variant_size' => $img->getSize(),
                    'variant_type' => $filetype,
                    'variant_isprimary' => 1
                ]);

                db_connect()->transComplete();
            } catch (DatabaseException $e) {
                return redirect()->back()->with('error', 'Something went wrong');
            }

            return redirect()->back()->with('success', 'Image has been uploaded successfully');
        }

        return redirect()->back()->with("userfile_error", "The file has already been moved.");
    }

    /**
     * Edit photo variant
     * 
     * @param string|int $photo_no
     * 
     * @return string
     */
    public function edit($photo_no)
    {
        $this->addJsEntries('js/admin/variant-edit-photo.js');

        $model = model(VariantModel::class);
        $colorModel = model(ColorModel::class);

        $data['cc'] = $model->getVariantPhotoDetails($photo_no);
        $data['colors'] = $colorModel->getColors();

        return view('admin/variants/variant-edit-photo', $data);
    }

    public function show() {}

    /**
     * Update Photo detail of a variant
     *
     * @param string|int $vehicle_no
     * @param string|int $variant_no
     * @param string|int $photo_no
     * 
     * @return void
     */
    public function update($vehicle_no, $variant_no, $photo_no)
    {
        $color = $this->request->getPost('color_no');

        /** @var Validation */
        $validation = service('validation');

        $validation->setRule('color', 'Color', 'required');

        if (!$validation->run(['color' => $color])) {
            return redirect()
                ->to("/admin/vehicles/{$vehicle_no}/variants/{$variant_no}/photos/{$photo_no}")
                ->with('error', $validation->getError('color'));
        }

        $photoModel = model(PhotoModel::class);

        $photoModel->update($photo_no, [
            'color_no' => $color,
        ]);

        return redirect()->to("/admin/vehicles/{$vehicle_no}/variants/{$variant_no}/photos/{$photo_no}")->with('success', 'Successfully updated');
    }

    /**
     * Delete variant photo
     *
     * @param string|int $vehicle_no
     * @param string|int $variant_no
     * @param string|int $photo_no
     * 
     * @return void
     */
    public function delete($vehicle_no, $variant_no, $photo_no)
    {
        if (!$photo_no) {
            return redirect()->back();
        }

        $photoModel = model(PhotoModel::class);

        $photo = $photoModel->find($photo_no);

        if (empty($photo)) {
            return redirect()->to("/admin/vehicles/{$vehicle_no}/{$variant_no}/photos")->with('error', 'image not found');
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

        return redirect()->to("/admin/vehicles/{$vehicle_no}/variants/{$variant_no}/photos")->with('success', 'Image has been deleted successfully');
    }

    public function reorder($vehicleNo, $variantNo)
    {
        $ids = $this->request->getJSON(true)['ids'] ?? [];
        $db  = db_connect();

        $rows  = $db
            ->table('photos')
            ->select('photo_no')
            ->where('variant_no', $variantNo)
            ->where('variant_isprimary', 1)
            ->get()
            ->getResultArray();
        $owned = array_map('intval', array_column($rows, 'photo_no'));
        $ids   = array_map('intval', (array) $ids);

        // the list must contain exactly this variant's photos
        $sent = $ids;
        sort($sent);
        sort($owned);
        if ($sent !== $owned) {
            return $this->response->setStatusCode(422);
        }

        $db->transStart();
        foreach ($ids as $i => $id) {
            $db->table('photos')->where('photo_no', $id)->update(['variant_order' => $i + 1]);
        }
        $db->transComplete();

        if (! $db->transStatus()) {
            return $this->response->setStatusCode(500);
        }

        return $this->response->setJSON(['csrfName' => csrf_token(), 'csrfHash' => csrf_hash()]);
    }
}
