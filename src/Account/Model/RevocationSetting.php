<?php
/*
 * Copyright 2016 Game Server Services, Inc. or its affiliates. All Rights
 * Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License").
 * You may not use this file except in compliance with the License.
 * A copy of the License is located at
 *
 *  http://www.apache.org/licenses/LICENSE-2.0
 *
 * or in the "license" file accompanying this file. This file is distributed
 * on an "AS IS" BASIS, WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either
 * express or implied. See the License for the specific language governing
 * permissions and limitations under the License.
 */

namespace Gs2\Account\Model;

use Gs2\Core\Model\IModel;


/**
 * Authorization Revocation Setting
 *
 * @see https://docs.gs2.io/api_reference/account/sdk/#revocationsetting
 */
class RevocationSetting implements IModel {
	/**
     * @var bool Revoke when Takeover Information is deleted
	 */
	private $revokeOnDeleteTakeOver;
	/**
     * @var bool Revoke when the Account is deleted
	 */
	private $revokeOnDeleteAccount;
    /** @return bool|null Revoke when Takeover Information is deleted */
	public function getRevokeOnDeleteTakeOver(): ?bool {
		return $this->revokeOnDeleteTakeOver;
	}
    /** @param bool|null $revokeOnDeleteTakeOver Revoke when Takeover Information is deleted */
	public function setRevokeOnDeleteTakeOver(?bool $revokeOnDeleteTakeOver) {
		$this->revokeOnDeleteTakeOver = $revokeOnDeleteTakeOver;
	}
    /**
     * @param bool|null $revokeOnDeleteTakeOver Revoke when Takeover Information is deleted
     * @return RevocationSetting
     */
	public function withRevokeOnDeleteTakeOver(?bool $revokeOnDeleteTakeOver): RevocationSetting {
		$this->revokeOnDeleteTakeOver = $revokeOnDeleteTakeOver;
		return $this;
	}
    /** @return bool|null Revoke when the Account is deleted */
	public function getRevokeOnDeleteAccount(): ?bool {
		return $this->revokeOnDeleteAccount;
	}
    /** @param bool|null $revokeOnDeleteAccount Revoke when the Account is deleted */
	public function setRevokeOnDeleteAccount(?bool $revokeOnDeleteAccount) {
		$this->revokeOnDeleteAccount = $revokeOnDeleteAccount;
	}
    /**
     * @param bool|null $revokeOnDeleteAccount Revoke when the Account is deleted
     * @return RevocationSetting
     */
	public function withRevokeOnDeleteAccount(?bool $revokeOnDeleteAccount): RevocationSetting {
		$this->revokeOnDeleteAccount = $revokeOnDeleteAccount;
		return $this;
	}

    public static function fromJson(?array $data): ?RevocationSetting {
        if ($data === null) {
            return null;
        }
        return (new RevocationSetting())
            ->withRevokeOnDeleteTakeOver(array_key_exists('revokeOnDeleteTakeOver', $data) ? $data['revokeOnDeleteTakeOver'] : null)
            ->withRevokeOnDeleteAccount(array_key_exists('revokeOnDeleteAccount', $data) ? $data['revokeOnDeleteAccount'] : null);
    }

    public function toJson(): array {
        return array(
            "revokeOnDeleteTakeOver" => $this->getRevokeOnDeleteTakeOver(),
            "revokeOnDeleteAccount" => $this->getRevokeOnDeleteAccount(),
        );
    }
}