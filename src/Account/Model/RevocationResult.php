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
 * Authorization Revocation Result
 *
 * @see https://docs.gs2.io/api_reference/account/sdk/#revocationresult
 */
class RevocationResult implements IModel {
	/**
     * @var string Authorization revocation result GRN
	 */
	private $revocationResultId;
	/**
     * @var string Schedule key
	 */
	private $scheduleKey;
	/**
     * @var string User ID
	 */
	private $userId;
	/**
     * @var int Slot Number
	 */
	private $type;
	/**
     * @var string Operation that caused the revocation
	 */
	private $trigger;
	/**
     * @var string Result
	 */
	private $status;
	/**
     * @var string Reason for failure
	 */
	private $reason;
	/**
     * @var int Number of times the revocation request to the IdP was attempted
	 */
	private $attempts;
	/**
     * @var int Time when the revocation was accepted
	 */
	private $requestedAt;
	/**
     * @var int Creation Timestamp
	 */
	private $createdAt;
	/**
     * @var int Revision
	 */
	private $revision;
    /** @return string|null Authorization revocation result GRN */
	public function getRevocationResultId(): ?string {
		return $this->revocationResultId;
	}
    /** @param string|null $revocationResultId Authorization revocation result GRN */
	public function setRevocationResultId(?string $revocationResultId) {
		$this->revocationResultId = $revocationResultId;
	}
    /**
     * @param string|null $revocationResultId Authorization revocation result GRN
     * @return RevocationResult
     */
	public function withRevocationResultId(?string $revocationResultId): RevocationResult {
		$this->revocationResultId = $revocationResultId;
		return $this;
	}
    /** @return string|null Schedule key */
	public function getScheduleKey(): ?string {
		return $this->scheduleKey;
	}
    /** @param string|null $scheduleKey Schedule key */
	public function setScheduleKey(?string $scheduleKey) {
		$this->scheduleKey = $scheduleKey;
	}
    /**
     * @param string|null $scheduleKey Schedule key
     * @return RevocationResult
     */
	public function withScheduleKey(?string $scheduleKey): RevocationResult {
		$this->scheduleKey = $scheduleKey;
		return $this;
	}
    /** @return string|null User ID */
	public function getUserId(): ?string {
		return $this->userId;
	}
    /** @param string|null $userId User ID */
	public function setUserId(?string $userId) {
		$this->userId = $userId;
	}
    /**
     * @param string|null $userId User ID
     * @return RevocationResult
     */
	public function withUserId(?string $userId): RevocationResult {
		$this->userId = $userId;
		return $this;
	}
    /** @return int|null Slot Number */
	public function getType(): ?int {
		return $this->type;
	}
    /** @param int|null $type Slot Number */
	public function setType(?int $type) {
		$this->type = $type;
	}
    /**
     * @param int|null $type Slot Number
     * @return RevocationResult
     */
	public function withType(?int $type): RevocationResult {
		$this->type = $type;
		return $this;
	}
    /** @return string|null Operation that caused the revocation */
	public function getTrigger(): ?string {
		return $this->trigger;
	}
    /** @param string|null $trigger Operation that caused the revocation */
	public function setTrigger(?string $trigger) {
		$this->trigger = $trigger;
	}
    /**
     * @param string|null $trigger Operation that caused the revocation
     * @return RevocationResult
     */
	public function withTrigger(?string $trigger): RevocationResult {
		$this->trigger = $trigger;
		return $this;
	}
    /** @return string|null Result */
	public function getStatus(): ?string {
		return $this->status;
	}
    /** @param string|null $status Result */
	public function setStatus(?string $status) {
		$this->status = $status;
	}
    /**
     * @param string|null $status Result
     * @return RevocationResult
     */
	public function withStatus(?string $status): RevocationResult {
		$this->status = $status;
		return $this;
	}
    /** @return string|null Reason for failure */
	public function getReason(): ?string {
		return $this->reason;
	}
    /** @param string|null $reason Reason for failure */
	public function setReason(?string $reason) {
		$this->reason = $reason;
	}
    /**
     * @param string|null $reason Reason for failure
     * @return RevocationResult
     */
	public function withReason(?string $reason): RevocationResult {
		$this->reason = $reason;
		return $this;
	}
    /** @return int|null Number of times the revocation request to the IdP was attempted */
	public function getAttempts(): ?int {
		return $this->attempts;
	}
    /** @param int|null $attempts Number of times the revocation request to the IdP was attempted */
	public function setAttempts(?int $attempts) {
		$this->attempts = $attempts;
	}
    /**
     * @param int|null $attempts Number of times the revocation request to the IdP was attempted
     * @return RevocationResult
     */
	public function withAttempts(?int $attempts): RevocationResult {
		$this->attempts = $attempts;
		return $this;
	}
    /** @return int|null Time when the revocation was accepted */
	public function getRequestedAt(): ?int {
		return $this->requestedAt;
	}
    /** @param int|null $requestedAt Time when the revocation was accepted */
	public function setRequestedAt(?int $requestedAt) {
		$this->requestedAt = $requestedAt;
	}
    /**
     * @param int|null $requestedAt Time when the revocation was accepted
     * @return RevocationResult
     */
	public function withRequestedAt(?int $requestedAt): RevocationResult {
		$this->requestedAt = $requestedAt;
		return $this;
	}
    /** @return int|null Creation Timestamp */
	public function getCreatedAt(): ?int {
		return $this->createdAt;
	}
    /** @param int|null $createdAt Creation Timestamp */
	public function setCreatedAt(?int $createdAt) {
		$this->createdAt = $createdAt;
	}
    /**
     * @param int|null $createdAt Creation Timestamp
     * @return RevocationResult
     */
	public function withCreatedAt(?int $createdAt): RevocationResult {
		$this->createdAt = $createdAt;
		return $this;
	}
    /** @return int|null Revision */
	public function getRevision(): ?int {
		return $this->revision;
	}
    /** @param int|null $revision Revision */
	public function setRevision(?int $revision) {
		$this->revision = $revision;
	}
    /**
     * @param int|null $revision Revision
     * @return RevocationResult
     */
	public function withRevision(?int $revision): RevocationResult {
		$this->revision = $revision;
		return $this;
	}

    public static function fromJson(?array $data): ?RevocationResult {
        if ($data === null) {
            return null;
        }
        return (new RevocationResult())
            ->withRevocationResultId(array_key_exists('revocationResultId', $data) && $data['revocationResultId'] !== null ? $data['revocationResultId'] : null)
            ->withScheduleKey(array_key_exists('scheduleKey', $data) && $data['scheduleKey'] !== null ? $data['scheduleKey'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withType(array_key_exists('type', $data) && $data['type'] !== null ? $data['type'] : null)
            ->withTrigger(array_key_exists('trigger', $data) && $data['trigger'] !== null ? $data['trigger'] : null)
            ->withStatus(array_key_exists('status', $data) && $data['status'] !== null ? $data['status'] : null)
            ->withReason(array_key_exists('reason', $data) && $data['reason'] !== null ? $data['reason'] : null)
            ->withAttempts(array_key_exists('attempts', $data) && $data['attempts'] !== null ? $data['attempts'] : null)
            ->withRequestedAt(array_key_exists('requestedAt', $data) && $data['requestedAt'] !== null ? $data['requestedAt'] : null)
            ->withCreatedAt(array_key_exists('createdAt', $data) && $data['createdAt'] !== null ? $data['createdAt'] : null)
            ->withRevision(array_key_exists('revision', $data) && $data['revision'] !== null ? $data['revision'] : null);
    }

    public function toJson(): array {
        return array(
            "revocationResultId" => $this->getRevocationResultId(),
            "scheduleKey" => $this->getScheduleKey(),
            "userId" => $this->getUserId(),
            "type" => $this->getType(),
            "trigger" => $this->getTrigger(),
            "status" => $this->getStatus(),
            "reason" => $this->getReason(),
            "attempts" => $this->getAttempts(),
            "requestedAt" => $this->getRequestedAt(),
            "createdAt" => $this->getCreatedAt(),
            "revision" => $this->getRevision(),
        );
    }
}