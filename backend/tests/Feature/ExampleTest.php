<?php

// Placeholder test - akan diisi pada task berikutnya
test('aplikasi berjalan dengan baik', function () {
    $response = $this->get('/up');
    $response->assertStatus(200);
});
