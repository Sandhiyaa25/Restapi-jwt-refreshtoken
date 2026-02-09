<?php

/**
 * Patient Controller
 * Handles patient CRUD operations
 */

class PatientController {
    private $patientModel;

    public function __construct() {
        $this->patientModel = new Patient();
    }

    /**
     * Get all patients
     * GET /api/patients
     */
    public function index($request) {
        $patients = $this->patientModel->getAll();
        Response::success($patients, 'Patients retrieved successfully');
    }

    /**
     * Get single patient
     * GET /api/patients/{id}
     */
    public function show($request, $id) {
        $patient = $this->patientModel->findById($id);

        if (!$patient) {
            Response::notFound('Patient not found');
        }

        Response::success($patient, 'Patient retrieved successfully');
    }

    /**
     * Create new patient
     * POST /api/patients
     */
    public function store($request) {
        $data = $request['body'];

        // Validation
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'Name is required';
        }

        if (empty($data['age'])) {
            $errors['age'] = 'Age is required';
        } elseif (!is_numeric($data['age']) || $data['age'] < 0) {
            $errors['age'] = 'Age must be a positive number';
        }

        if (empty($data['gender'])) {
            $errors['gender'] = 'Gender is required';
        } elseif (!in_array(strtolower($data['gender']), ['male', 'female', 'other'])) {
            $errors['gender'] = 'Gender must be Male, Female, or Other';
        }

        if (empty($data['phone'])) {
            $errors['phone'] = 'Phone is required';
        }

        if (empty($data['address'])) {
            $errors['address'] = 'Address is required';
        }

        if (!empty($errors)) {
            Response::validationError($errors);
        }

        // Create patient
        $patient = $this->patientModel->create($data);

        Response::success($patient, 'Patient created successfully', 201);
    }

    /**
     * Update patient
     * PUT /api/patients/{id}
     */
    public function update($request, $id) {
        $data = $request['body'];

        // Check if patient exists
        $existingPatient = $this->patientModel->findById($id);
        if (!$existingPatient) {
            Response::notFound('Patient not found');
        }

        // Validation
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'Name is required';
        }

        if (empty($data['age'])) {
            $errors['age'] = 'Age is required';
        } elseif (!is_numeric($data['age']) || $data['age'] < 0) {
            $errors['age'] = 'Age must be a positive number';
        }

        if (empty($data['gender'])) {
            $errors['gender'] = 'Gender is required';
        } elseif (!in_array(strtolower($data['gender']), ['male', 'female', 'other'])) {
            $errors['gender'] = 'Gender must be Male, Female, or Other';
        }

        if (empty($data['phone'])) {
            $errors['phone'] = 'Phone is required';
        }

        if (empty($data['address'])) {
            $errors['address'] = 'Address is required';
        }

        if (!empty($errors)) {
            Response::validationError($errors);
        }

        // Update patient
        $result = $this->patientModel->update($id, $data);

        if (!$result) {
            Response::error('Failed to update patient', 500);
        }

        // Get updated patient
        $patient = $this->patientModel->findById($id);
        Response::success($patient, 'Patient updated successfully');
    }
// patch

public function patch($request, $id) {
    $data = $request['body'];

    // Check if patient exists
    $existingPatient = $this->patientModel->findById($id);
    if (!$existingPatient) {
        Response::notFound('Patient not found');
    }

    $errors = [];

    // Validate only provided fields
    if (isset($data['name']) && empty($data['name'])) {
        $errors['name'] = 'Name cannot be empty';
    }

    if (isset($data['age'])) {
        if (!is_numeric($data['age']) || $data['age'] < 0) {
            $errors['age'] = 'Age must be a positive number';
        }
    }

    if (isset($data['gender'])) {
        if (!in_array(strtolower($data['gender']), ['male', 'female', 'other'])) {
            $errors['gender'] = 'Gender must be Male, Female, or Other';
        }
    }

    if (isset($data['phone']) && empty($data['phone'])) {
        $errors['phone'] = 'Phone cannot be empty';
    }

    if (isset($data['address']) && empty($data['address'])) {
        $errors['address'] = 'Address cannot be empty';
    }

    if (!empty($errors)) {
        Response::validationError($errors);
    }

    // Only allow specific fields to be updated
    $allowedFields = ['name', 'age', 'gender', 'phone', 'address'];
    $filteredData = array_intersect_key($data, array_flip($allowedFields));

    if (empty($filteredData)) {
        Response::error('No valid fields provided for update', 400);
    }

    $result = $this->patientModel->update($id, $filteredData);

    if (!$result) {
        Response::error('Failed to update patient', 500);
    }

    $patient = $this->patientModel->findById($id);

    Response::success($patient, 'Patient partially updated successfully');
}

    /**
     * Delete patient
     * DELETE /api/patients/{id}
     */
    public function destroy($request, $id) {
        // Check if patient exists
        $patient = $this->patientModel->findById($id);
        if (!$patient) {
            Response::notFound('Patient not found');
        }

        // Delete patient
        $result = $this->patientModel->delete($id);

        if (!$result) {
            Response::error('Failed to delete patient', 500);
        }

        Response::success([], 'Patient deleted successfully');
    }
}