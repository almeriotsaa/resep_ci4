<?php

namespace App\Controllers;

use App\Models\RecipeModel;

class RecipeController extends BaseController
{
    public function index()
    {
        $model = new RecipeModel();
        $data['recipes'] = $model->findAll();

        return view('recipes/index', $data);
    }

    public function detail($id)
    {
        $model = new \App\Models\RecipeModel();
        $data['recipe'] = $model->find($id);

        return view('recipes/detail', $data);
    }

    public function create()
    {
        return view('recipes/create');
    }

    public function store()
    {
        $model = new RecipeModel();

        $file = $this->request->getFile('image');
        $namaFile = $file->getRandomName();
        $file->move('uploads', $namaFile);

        $model->save([
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'ingredients' => $this->request->getPost('ingredients'),
            'image' => $namaFile
        ]);

        return redirect()->to('/recipes');
    }

    public function edit($id)
    {
        $model = new RecipeModel();
        $data['recipe'] = $model->find($id);

        return view('recipes/edit', $data);
    }

    public function update($id)
    {
        $model = new RecipeModel();
        $file = $this->request->getFile('image');

        if ($file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads', $namaFile);
        } else {
            $namaFile = $this->request->getPost('old_image');
        }

        $model->update($id, [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'ingredients' => $this->request->getPost('ingredients'),
            'image' => $namaFile
        ]);

        return redirect()->to('/recipes');
    }

    public function delete($id)
    {
        $model = new RecipeModel();
        $model->delete($id);

        return redirect()->to('/recipes');
    }
}
