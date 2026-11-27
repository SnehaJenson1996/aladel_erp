<?php
class Login_model extends CI_Model {

    public function __construct()
    {
        $this->load->database();
    }

     public function validate()
{
    $user_login = $this->input->post('user_login');
    $user_password = $this->input->post('user_password');

    // Find user only by username/login
    $this->db->select('u.*, em.dashboard_id');
    $this->db->from('users u');
    $this->db->join(
        'employee_master em',
        'em.employee_id = u.employee_id',
        'left'
    );
    $this->db->where('u.user_login', $user_login);
    $this->db->where('u.active', 1);

    $user = $this->db->get()->row();

    if (!$user) {
        return false;
    }

    $is_password_valid = false;

    /*
     * Check hashed password
     */
    if (
        strpos($user->user_password, '$2y$') === 0 ||
        strpos($user->user_password, '$2a$') === 0 ||
        strpos($user->user_password, '$2b$') === 0
    ) {

        $is_password_valid = password_verify(
            $user_password,
            $user->user_password
        );

    } else {

        /*
         * Existing plain-text password
         *
         * If correct, automatically convert it
         * to a secure password hash.
         */
        if (hash_equals($user->user_password, $user_password)) {

            $new_password_hash = password_hash(
                $user_password,
                PASSWORD_DEFAULT
            );

            $this->db
                ->where('user_id', $user->user_id)
                ->update('users', [
                    'user_password' => $new_password_hash
                ]);

            $is_password_valid = true;
        }
    }

    if (!$is_password_valid) {
        return false;
    }

    /*
     * Return same structure expected by
     * validate_credentials()
     */
    return [$user];
}
}