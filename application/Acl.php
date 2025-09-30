<?php
class ACL {
    private $_registry;
    private $_db;
    private $_id;
    private $_role;
    private $_permisos;

    public function __construct($id = false) {
        if ($id) {
            $this->_id = (int) $id;
        } else {
            if (Session::get('id_usuario')) {
                $this->_id = Session::get('id_usuario');
            } else {
                $this->_id = 0;
            }
        }

        $this->_registry = Registry::getInstancia();
        $this->_db = $this->_registry->_db;
        $this->_role = $this->getRole();
        $this->_permisos = $this->getPermisosRole();
        $this->compilarAcl();
    }

    public function compilarAcl() {
        $this->_permisos = array_merge($this->_permisos, $this->getPermisosUsuario());
    }

    public function getRole() {
        $role = $this->_db->query("SELECT `role` FROM `usuarios` WHERE `id` = {$this->_id};");
        $result = $role->fetch(PDO::FETCH_ASSOC);
        // Return default role or empty string if no result is found
        return $result ? $result['role'] : '';
    }

    public function getPermisosRoleId() {
        // If role is empty, return empty array to avoid invalid queries
        if (empty($this->_role)) {
            return [];
        }
        $ids = $this->_db->query("SELECT `permiso` FROM `permisos_role` WHERE `role` = '{$this->_role}';");
        $ids = $ids->fetchAll(PDO::FETCH_ASSOC);

        $id = array();
        for ($i = 0; $i < count($ids); $i++) {
            $id[] = $ids[$i]['permiso'];
        }
        return $id;
    }

    public function getPermisosRole() {
        // If role is empty, return empty array to avoid invalid queries
        if (empty($this->_role)) {
            return [];
        }
        $permisos = $this->_db->query("SELECT * FROM `permisos_role` WHERE `role` = '{$this->_role}';");
        $permisos = $permisos->fetchAll(PDO::FETCH_ASSOC);
        $data = array();
        for ($i = 0; $i < count($permisos); $i++) {
            $key = $this->getPermisoKey($permisos[$i]['permiso']);
            if ($key == '') {
                continue;
            }
            if ($permisos[$i]['valor'] == 1) {
                $v = true;
            } else {
                $v = false;
            }

            $data[$key] = array(
                'key' => $key,
                'permiso' => $this->getPermisoNombre($permisos[$i]['permiso']),
                'valor' => $v,
                'heredado' => true,
                'id' => $permisos[$i]['permiso'],
            );
        }

        return $data;
    }

    public function getPermisoKey($permisoID) {
        $permisoID = (int) $permisoID;
        $key = $this->_db->query("SELECT `key` FROM `permisos` WHERE `id_permiso` = {$permisoID};");
        $result = $key->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['key'] : '';
    }

    public function getPermisoNombre($permisoID) {
        $permisoID = (int) $permisoID;
        $permiso = $this->_db->query("SELECT `permiso` FROM `permisos` WHERE `id_permiso` = {$permisoID};");
        $result = $permiso->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['permiso'] : '';
    }

    public function getPermisosUsuario() {
        $ids = $this->getPermisosRoleId();
        
        if (count($ids)) {
            $permisos = $this->_db->query("SELECT * FROM `permisos_usuario` WHERE `usuario` = {$this->_id} AND `permiso` IN(" . implode(",", $ids) . ");");
            $permisos = $permisos->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $permisos = array();
        }

        $data = array();
        for ($i = 0; $i < count($permisos); $i++) {
            $key = $this->getPermisoKey($permisos[$i]['permiso']);
            if ($key == '') {
                continue;
            }
            if ($permisos[$i]['valor'] == 1) {
                $v = true;
            } else {
                $v = false;
            }

            $data[$key] = array(
                'key' => $key,
                'permiso' => $this->getPermisoNombre($permisos[$i]['permiso']),
                'valor' => $v,
                'heredado' => false,
                'id' => $permisos[$i]['permiso'],
            );
        }

        return $data;
    }

    public function getPermisos() {
        if (isset($this->_permisos) && count($this->_permisos)) {
            return $this->_permisos;
        }
        return []; // Return empty array if no permissions
    }

    public function permiso($key) {
        if (array_key_exists($key, $this->_permisos)) {
            if ($this->_permisos[$key]['valor'] == true || $this->_permisos[$key]['valor'] == 1) {
                return true;
            }
        }

        return false;
    }

    public function acceso($key, $codigo = false) {
        if ($this->permiso($key)) {
            Session::tiempo();
            return;
        }
        header('location: ' . BASE_URL . 'error/access/5050');
        exit;
    }
}
?>