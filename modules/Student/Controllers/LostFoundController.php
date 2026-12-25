<?php
class LostFoundController extends Controller
{
    public function index()
    {
        // AJAX search request: send only the matching reports as JSON.
        if (isset($_GET['search'])) {
            $this->search();
        }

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

    private function search()
    {
        $text = is_string($_GET['search']) ? trim($_GET['search']) : '';
        $type = $_GET['type'] ?? 'all';
        if (!in_array($type, ['Lost', 'Found'], true)) {
            $type = 'all';
        }

        $lostFoundModel = new LostFound($this->conn);
        $items = $lostFoundModel->searchOpenReports($text, $type);

        foreach ($items as $key => $item) {
            $items[$key]['dateLabel'] = date('d M Y', strtotime($item['lfDate']));
        }

        header('Content-Type: application/json');
        echo json_encode($items);
        exit();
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
