<?php

test('root redirects to admin dashboard', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('admin.screenshots.index'));
});
