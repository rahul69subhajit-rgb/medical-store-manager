<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\OldInput;
use App\Core\View;
use App\Repositories\ActivityRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\MedicineRepository;
use App\Support\Pagination;
use App\Support\Validate;

final class MedicineController
{
    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $category = Validate::int($_GET, 'category');
        $status = (string) ($_GET['status'] ?? '');
        $page = Validate::int($_GET, 'page', 1);
        $result = MedicineRepository::paginate($search, $category, $status, 20, Pagination::make(0, $page)->offset());
        $pagination = Pagination::make($result['total'], $page);

        View::render('medicines.index', [
            'pageTitle' => 'Medicines',
            'active' => 'medicines',
            'medicines' => $result['rows'],
            'categories' => CategoryRepository::active(),
            'search' => $search,
            'categoryId' => $category,
            'status' => $status,
            'pagination' => $pagination,
        ], 'app');
    }

    public function create(): void
    {
        View::render('medicines.form', [
            'pageTitle' => 'Add medicine',
            'active' => 'medicines',
            'medicine' => null,
            'categories' => CategoryRepository::active(),
            'units' => ['strip', 'tablet', 'bottle', 'tube', 'box', 'vial', 'sachet', 'unit'],
        ], 'app');
    }

    public function edit(string $id): void
    {
        $medicine = MedicineRepository::find((int) $id);
        if ($medicine === null) {
            Flash::error('Medicine not found.');
            redirect('/medicines');
        }
        View::render('medicines.form', [
            'pageTitle' => 'Edit medicine',
            'active' => 'medicines',
            'medicine' => $medicine,
            'categories' => CategoryRepository::active(),
            'units' => ['strip', 'tablet', 'bottle', 'tube', 'box', 'vial', 'sachet', 'unit'],
        ], 'app');
    }

    public function store(): void
    {
        Csrf::requireValid();
        OldInput::keep();
        $data = self::data();
        $errors = Validate::check($_POST, self::rules());
        if ($errors !== []) {
            Flash::error(reset($errors));
            redirect('/medicines/create');
        }
        $id = MedicineRepository::create($data);
        ActivityRepository::log(current_user()['id'], 'medicine.created', 'medicine', $id, ['name' => $data['name']]);
        OldInput::clear();
        Flash::success('Medicine added successfully.');
        redirect('/medicines');
    }

    public function update(string $id): void
    {
        Csrf::requireValid();
        $medicine = MedicineRepository::find((int) $id);
        if ($medicine === null) {
            Flash::error('Medicine not found.');
            redirect('/medicines');
        }
        OldInput::keep();
        $errors = Validate::check($_POST, self::rules());
        if ($errors !== []) {
            Flash::error(reset($errors));
            redirect('/medicines/' . $id . '/edit');
        }
        $data = self::data();
        $data['is_active'] = isset($_POST['is_active']);
        MedicineRepository::update((int) $id, $data);
        ActivityRepository::log(current_user()['id'], 'medicine.updated', 'medicine', (int) $id);
        OldInput::clear();
        Flash::success('Medicine updated successfully.');
        redirect('/medicines');
    }

    public function destroy(string $id): void
    {
        Csrf::requireValid();
        MedicineRepository::deactivate((int) $id);
        ActivityRepository::log(current_user()['id'], 'medicine.archived', 'medicine', (int) $id);
        Flash::success('Medicine archived. Existing records are preserved.');
        redirect('/medicines');
    }

    /** @return array<string, string> */
    private static function rules(): array
    {
        return [
            'name' => 'required|max:180',
            'generic_name' => 'max:180',
            'manufacturer' => 'max:150',
            'unit' => 'required|in:strip,tablet,bottle,tube,box,vial,sachet,unit',
            'mrp' => 'required|numeric',
            'purchase_price' => 'numeric',
            'gst_rate' => 'numeric',
            'reorder_level' => 'integer',
            'description' => 'max:2000',
        ];
    }

    /** @return array<string, mixed> */
    private static function data(): array
    {
        return [
            'name' => Validate::str($_POST, 'name'),
            'generic_name' => Validate::str($_POST, 'generic_name'),
            'category_id' => Validate::int($_POST, 'category_id'),
            'manufacturer' => Validate::str($_POST, 'manufacturer'),
            'unit' => Validate::str($_POST, 'unit'),
            'mrp' => Validate::float($_POST, 'mrp'),
            'purchase_price' => Validate::float($_POST, 'purchase_price'),
            'gst_rate' => Validate::float($_POST, 'gst_rate'),
            'reorder_level' => Validate::int($_POST, 'reorder_level'),
            'description' => Validate::str($_POST, 'description'),
        ];
    }
}
