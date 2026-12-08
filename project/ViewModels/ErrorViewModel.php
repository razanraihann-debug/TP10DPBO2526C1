<?php
class ErrorViewModel extends ViewModel
{
    public function show(string $heading, string $message): string
    {
        $content = $this->render('error', [
            'heading' => $heading,
            'message' => $message,
        ]);
        return $this->page($content, '');
    }
}
