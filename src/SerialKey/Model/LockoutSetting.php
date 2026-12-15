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

namespace Gs2\SerialKey\Model;

use Gs2\Core\Model\IModel;


/**
 * Lockout Configuration
 *
 * @see https://docs.gs2.io/api_reference/serial_key/sdk/#lockoutsetting
 */
class LockoutSetting implements IModel {
	/**
     * @var int Maximum Number of Failed Attempts
	 */
	private $maxFailedAttempts;
	/**
     * @var int Counting Period (minutes)
	 */
	private $countingPeriodMinutes;
	/**
     * @var int Lockout Duration (minutes)
	 */
	private $lockoutMinutes;
    /** @return int|null Maximum Number of Failed Attempts */
	public function getMaxFailedAttempts(): ?int {
		return $this->maxFailedAttempts;
	}
    /** @param int|null $maxFailedAttempts Maximum Number of Failed Attempts */
	public function setMaxFailedAttempts(?int $maxFailedAttempts) {
		$this->maxFailedAttempts = $maxFailedAttempts;
	}
    /**
     * @param int|null $maxFailedAttempts Maximum Number of Failed Attempts
     * @return LockoutSetting
     */
	public function withMaxFailedAttempts(?int $maxFailedAttempts): LockoutSetting {
		$this->maxFailedAttempts = $maxFailedAttempts;
		return $this;
	}
    /** @return int|null Counting Period (minutes) */
	public function getCountingPeriodMinutes(): ?int {
		return $this->countingPeriodMinutes;
	}
    /** @param int|null $countingPeriodMinutes Counting Period (minutes) */
	public function setCountingPeriodMinutes(?int $countingPeriodMinutes) {
		$this->countingPeriodMinutes = $countingPeriodMinutes;
	}
    /**
     * @param int|null $countingPeriodMinutes Counting Period (minutes)
     * @return LockoutSetting
     */
	public function withCountingPeriodMinutes(?int $countingPeriodMinutes): LockoutSetting {
		$this->countingPeriodMinutes = $countingPeriodMinutes;
		return $this;
	}
    /** @return int|null Lockout Duration (minutes) */
	public function getLockoutMinutes(): ?int {
		return $this->lockoutMinutes;
	}
    /** @param int|null $lockoutMinutes Lockout Duration (minutes) */
	public function setLockoutMinutes(?int $lockoutMinutes) {
		$this->lockoutMinutes = $lockoutMinutes;
	}
    /**
     * @param int|null $lockoutMinutes Lockout Duration (minutes)
     * @return LockoutSetting
     */
	public function withLockoutMinutes(?int $lockoutMinutes): LockoutSetting {
		$this->lockoutMinutes = $lockoutMinutes;
		return $this;
	}

    public static function fromJson(?array $data): ?LockoutSetting {
        if ($data === null) {
            return null;
        }
        return (new LockoutSetting())
            ->withMaxFailedAttempts(array_key_exists('maxFailedAttempts', $data) && $data['maxFailedAttempts'] !== null ? $data['maxFailedAttempts'] : null)
            ->withCountingPeriodMinutes(array_key_exists('countingPeriodMinutes', $data) && $data['countingPeriodMinutes'] !== null ? $data['countingPeriodMinutes'] : null)
            ->withLockoutMinutes(array_key_exists('lockoutMinutes', $data) && $data['lockoutMinutes'] !== null ? $data['lockoutMinutes'] : null);
    }

    public function toJson(): array {
        return array(
            "maxFailedAttempts" => $this->getMaxFailedAttempts(),
            "countingPeriodMinutes" => $this->getCountingPeriodMinutes(),
            "lockoutMinutes" => $this->getLockoutMinutes(),
        );
    }
}