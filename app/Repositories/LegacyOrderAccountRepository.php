<?php

namespace App\Repositories;

use App\Enums\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;


class LegacyOrderAccountRepository extends Repository
{
	public function __construct()
	{
		
	}
	
	/* Account List
	 * @params: string
	 * @return: array
	 */
	private function _getConnectionByFactory($factory)
	{
		return match ($factory) 
		{
			Factory::TP->value	=> $this->connectOrderTP(),
			Factory::KH->value	=> $this->connectOrderKH(),
			Factory::TS->value	=> $this->connectOrderTS(),
			Factory::RL->value	=> $this->connectOrderRL(),
		};
	}
	
	/* Account List
	 * @params: 
	 * @return: array
	 */
	public function getAccountList($factory)
	{
		$db = $this->_getConnectionByFactory($factory);
		$result = $db
			->table('userType')
			->where('Active', 1)
			->select('Idx as id', 'Username as account', 'uname as name', 'pwdUpdateTime')
			->get()
			->toArray();
		
		return $result;
	}
	
	/* Account List
	 * @params: 
	 * @return: array
	 */
	public function extensionAccount($factory, $id, $time)
	{
		$db = $this->_getConnectionByFactory($factory);
		
		$result = $db
			->table('userType')
			->where('Idx', $id)
			->update(['pwdUpdateTime' => $time]);
			
		return TRUE;
	}
}
