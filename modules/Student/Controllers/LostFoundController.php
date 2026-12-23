<?php
class LostFoundController extends Controller
{
    public function index()
    {
        $lostFoundModel = new LostFound($this->conn);
        $items = $lostFoundModel->getOpenReports();

        $lostCount = 0;
        foreach ($items as $item) {
            if ($item['reportType'] === 'Lost') {
                $lostCount++;
            }
        }

        $this->view('lost-found', [
            'pageTitle' => 'Lost & Found',
            'styles' => ['css/student.css', 'css/lost-found.css'],
            'scripts' => ['js/lost-found.js'],
            'items' => $items,
            'lostCount' => $lostCount,
            'foundCount' => count($items) - $lostCount
        ]);
    }

    public function report()
    {
        $lostFoundModel = new LostFound($this->conn);
        $data = [
            'reportType' => $this->post('reportType'),
            'itemName' => $this->post('itemName'),
            'location' => $this->post('location'),
            'lfDate' => $this->post('lfDate'),
            'itemDescription' => $this->post('itemDescription')
        ];
        $error = $this->validate($data);

        if ($error !== '') {
            $this->setMessage($error, 'error');
        } elseif ($lostFoundModel->create($this->studentID, $data)) {
            $this->setMessage('Your item report has been submitted successfully.');
        } else {
            $this->setMessage('Your report could not be submitted. Please try again.', 'error');
        }

        $this->redirect('lost-found');
    }

    // Returns an error message, or an empty string when the data is valid.
    private function validate($data)
    {
        if (!in_array($data['reportType'], ['Lost', 'Found'], true)) {
            return 'Please select whether the item was lost or found.';
        }
        if (mb_strlen($data['itemName']) < 2 || mb_strlen($data['itemName']) > 150) {
            return 'Item name must be between 2 and 150 characters.';
        }
        if ($data['location'] === '' || mb_strlen($data['location']) > 200) {
            return 'Please enter a location (up to 200 characters).';
        }
        if (!$this->isValidDate($data['lfDate'], 'Y-m-d') || $data['lfDate'] > date('Y-m-d')) {
            return 'Please select a valid date that is today or earlier.';
        }
        if (mb_strlen($data['itemDescription']) < 5 || mb_strlen($data['itemDescription']) > 1000) {
            return 'Description must be between 5 and 1000 characters.';
        }
        return '';
    }
}
