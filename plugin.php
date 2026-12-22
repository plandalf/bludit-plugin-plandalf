<?php

use PlandalfBludit\Markup;

class PluginPlandalf extends Plugin
{
    public function init()
    {
        $this->dbFields = ['host' => 'admin.plandalf.dev', 'mode' => 'live', 'every' => false];
    }

    public function post()
    {
        require_once __DIR__ . '/Markup.php';
        $host = is_string($_POST['host'] ?? null) ? strtolower(trim($_POST['host'])) : '';
        if (Markup::host($host)) {
            $this->db['host'] = $host;
        }
        $this->db['mode'] = ($_POST['mode'] ?? '') === 'test' ? 'test' : 'live';
        $this->db['every'] = ($_POST['every'] ?? '') === '1';
        return $this->save();
    }

    public function form()
    {
        require_once __DIR__ . '/Markup.php';
        $host = htmlspecialchars($this->getValue('host', false), ENT_QUOTES);
        $test = $this->getValue('mode') === 'test' ? ' selected' : '';
        $checked = $this->getValue('every') ? ' checked' : '';
        return '<label>Shop host <input class="form-control" required name="host" pattern="([A-Za-z0-9\-]+\.)+plandalf\.dev"'
            . ' value="' . $host . '"></label><br><label>Default mode <select name="mode">'
            . '<option value="live">Live</option><option value="test"' . $test . '>Test</option></select></label>'
            . '<p><label><input type="checkbox" name="every" value="1"' . $checked . '> Load on every page</label></p>'
            . Markup::help();
    }

    public function beforeSiteLoad()
    {
        $login = (isset($_COOKIE["BLUDIT-KEY"]) || isset($_COOKIE["__Secure-BLUDIT-KEY"])) ? new Login() : null;
        require_once __DIR__ . '/Markup.php';
        $admin = $login?->isLogged() && $login->role() === 'admin';
        ob_start(fn($html) => Markup::page(
            $html,
            $this->getValue('host'),
            $this->getValue('mode'),
            (bool) $this->getValue('every'),
            $admin
        ));
    }

    public function afterSiteLoad()
    {
        ob_end_flush();
    }
}
