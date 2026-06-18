public function store()
{
    $this->oauth = new OAuth();
    if ($this->oauth->isLoggedIn()) {
        $OAuthModel = new OAuthModel();
        $model = $this->model;

        if ($this->request->getMethod() === 'post' && $this->validate([
            'name'        => 'required|min_length[3]|max_length[255]',
            'description' => 'required',
            'birthday'    => 'required|valid_date[Y-m-d]',
            'gender'      => 'required|in_list[0,1]',
        ])) {
            $data = [
                'name'        => $this->request->getPost('name'),
                'description' => $this->request->getPost('description'),
                'birthday'    => $this->request->getPost('birthday'),
                'gender'      => $this->request->getPost('gender'),
                'created_at'  => date('Y-m-d H:i:s', time()),
                'since'       => date('Y-m-d H:i:s', time()),
                'user_id'     => $OAuthModel->getUser()->id,
            ];
            $model->save($data);
            return $this->respondCreated(null, 'Rating created successfully');
        } else {
            return $this->respond($this->validator->getErrors());
        }
    } else {
        $this->oauth->server->getResponse()->send();
    }
}

public function delete($id = null)
{
    $this->oauth = new OAuth();
    if ($this->oauth->isloggedIn()) {
        $model = new RatingModel();
        $model->delete($id);
        return $this->respondDeleted(null, 'Rating deleted successfully');
    }
    $this->oauth->server->getResponse()->send();
}