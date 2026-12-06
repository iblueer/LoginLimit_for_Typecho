<?php
class LoginLimit_Action extends \Typecho\Widget implements \Widget\ActionInterface {

	private $db;
	private $options;
	private $prefix;

    /**
     *Action入口
     *@return redirect
     */
	public function action() {
		$this->db = \Typecho\Db::get();
		$this->prefix = $this->db->getPrefix();
		$this->options = \Widget\Options::alloc();
		$this->on($this->request->is('do=clearAll'))->clearAll();
		$this->on($this->request->is('do=deleteLog'))->deleteLog();
		$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'javascript:history.back(-1);';
		$this->response->redirect($referer);
	}

    /**
     *判断用户是否已登录，未登录自动跳转到登录页面
     *@return void
     */
    public function checkLogin() {
        $user = \Widget\User::alloc();
        if(! $user->hasLogin()) {
            \Widget\Notice::alloc()->set(_t("未登录"), 'error');
            $this->response->redirect($this->options->adminUrl);
        }

    }

    /**
     *清空数据表
     *@return void
     */
	public function clearAll() {
        $this->checkLogin();
		//清空数据表
		$sql = 'truncate table '.$this->prefix.'loginlog';
		if($this->db->query($sql) !== false) {
			\Widget\Notice::alloc()->set(_t("数据表已清空"));
		}
	}

    /**
     *删除选中记录
     *@return void
     */
	public function deleteLog() {
        $this->checkLogin();
		//删除选中的记录
		$lids = $this->request->filter('int')->getArray('id');
        $deleteCount = 0;
        if ($lids && is_array($lids)) {
            foreach ($lids as $lid) {
                if ($this->db->query($this->db->delete($this->prefix.'loginlog')->where('id = ?', $lid))) {
                    $deleteCount ++;
                }
            }
        }
        /** 提示信息 */
        \Widget\Notice::alloc()->set($deleteCount > 0 ? _t($deleteCount.'条记录已经删除') : _t('没有记录被删除'), NULL,
        $deleteCount > 0 ? 'success' : 'notice');
        
        /** 转向原页 */
        //$this->response->redirect(Typecho_Common::url('extending.php?panel=Links%2Fmanage-links.php', $this->options->adminUrl));
	}



}