<?php
class ComplaintController extends Controller
{
    private $categories = [
        'Classroom', 'Washroom', 'Electricity', 'Air Conditioning',
        'Internet', 'Furniture', 'Other'
    ];

    public function index()
    {
        $complaintModel = new Complaint($this->conn);
        $complaints = $complaintModel->getByStudent($this->studentID);
        $resolvedCount = 0;

        foreach ($complaints as $key => $complaint) {
            if ($complaint['complaintStatus'] === 'Resolved') {
                $resolvedCount++;
            }
            $complaints[$key]['title'] = $this->getTitle($complaint);
        }

        $this->view('complaints', [
            'pageTitle' => 'Complaints',
            'styles' => ['css/student.css', 'css/complaints.css'],
            'scripts' => ['js/complaints.js'],
            'categories' => $this->categories,
            'complaints' => $complaints,
            'openCount' => $complaintModel->countActive($this->studentID),
            'resolvedCount' => $resolvedCount
        ]);
    }

    public function submit()
    {
        $complaintModel = new Complaint($this->conn);
        $data = [
            'title' => $this->post('title'),
            'category' => $this->post('category'),
            'location' => $this->post('location'),
            'description' => $this->post('description')
        ];
        $error = $this->validate($data);

        if ($error !== '') {
            $this->setMessage($error, 'error');
        } elseif ($complaintModel->create($this->studentID, $this->buildDescription($data), $data['category'])) {
            $this->setMessage('Your complaint has been submitted successfully.');
        } else {
            $this->setMessage('Your complaint could not be submitted. Please try again.', 'error');
        }

        $this->redirect('complaints');
    }

    // Returns an error message, or an empty string when the data is valid.
    private function validate($data)
    {
        if ($data['title'] === '' || $data['category'] === ''
            || $data['location'] === '' || $data['description'] === '') {
            return 'Please complete all required fields.';
        }
        if (mb_strlen($data['title']) < 3 || mb_strlen($data['title']) > 100) {
            return 'Complaint title must be between 3 and 100 characters.';
        }
        if (!in_array($data['category'], $this->categories, true)) {
            return 'Please select a valid complaint category.';
        }
        if (mb_strlen($data['location']) > 120) {
            return 'Location must be 120 characters or fewer.';
        }
        if (mb_strlen($data['description']) < 10 || mb_strlen($data['description']) > 1000) {
            return 'Description must be between 10 and 1000 characters.';
        }
        return '';
    }

    // The Complaints table has no title or location column,
    // so these details are saved together in complaintDescription.
    private function buildDescription($data)
    {
        return "Title: " . $data['title']
            . "\nLocation: " . $data['location']
            . "\n\nDetails: " . $data['description'];
    }

    // Read the title back from the saved description.
    private function getTitle($complaint)
    {
        if (preg_match('/^Title: (.+)/', $complaint['complaintDescription'], $matches)) {
            return $matches[1];
        }
        return 'Complaint #' . $complaint['complaintID'];
    }
}
