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

namespace Gs2\StateMachine\Request;

use Gs2\Core\Control\Gs2BasicRequest;
use Gs2\StateMachine\Model\RandomUsed;
use Gs2\StateMachine\Model\RandomStatus;
use Gs2\StateMachine\Model\StackEntry;
use Gs2\StateMachine\Model\Variable;
use Gs2\StateMachine\Model\Status;

/**
 * Request for restoreStatusByUserId: Restore a deleted state machine by User ID
 *
 * @see https://docs.gs2.io/api_reference/state_machine/sdk/#restorestatusbyuserid
 */
class RestoreStatusByUserIdRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string User ID */
    private $userId;
    /** @var Status Status of the state machine to restore (the status as it was before it was deleted) */
    private $status;
    /** @var int Expiration date and time of the status to restore (if omitted, about 10 years from now) */
    private $ttlAt;
    /** @var string Time offset token */
    private $timeOffsetToken;
    /** @var string */
    private $duplicationAvoider;
    /** @return string|null Namespace name */
	public function getNamespaceName(): ?string {
		return $this->namespaceName;
	}
    /** @param string|null $namespaceName Namespace name */
	public function setNamespaceName(?string $namespaceName) {
		$this->namespaceName = $namespaceName;
	}
    /**
     * @param string|null $namespaceName Namespace name
     * @return RestoreStatusByUserIdRequest
     */
	public function withNamespaceName(?string $namespaceName): RestoreStatusByUserIdRequest {
		$this->namespaceName = $namespaceName;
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
     * @return RestoreStatusByUserIdRequest
     */
	public function withUserId(?string $userId): RestoreStatusByUserIdRequest {
		$this->userId = $userId;
		return $this;
	}
    /** @return Status|null Status of the state machine to restore (the status as it was before it was deleted) */
	public function getStatus(): ?Status {
		return $this->status;
	}
    /** @param Status|null $status Status of the state machine to restore (the status as it was before it was deleted) */
	public function setStatus(?Status $status) {
		$this->status = $status;
	}
    /**
     * @param Status|null $status Status of the state machine to restore (the status as it was before it was deleted)
     * @return RestoreStatusByUserIdRequest
     */
	public function withStatus(?Status $status): RestoreStatusByUserIdRequest {
		$this->status = $status;
		return $this;
	}
    /** @return int|null Expiration date and time of the status to restore (if omitted, about 10 years from now) */
	public function getTtlAt(): ?int {
		return $this->ttlAt;
	}
    /** @param int|null $ttlAt Expiration date and time of the status to restore (if omitted, about 10 years from now) */
	public function setTtlAt(?int $ttlAt) {
		$this->ttlAt = $ttlAt;
	}
    /**
     * @param int|null $ttlAt Expiration date and time of the status to restore (if omitted, about 10 years from now)
     * @return RestoreStatusByUserIdRequest
     */
	public function withTtlAt(?int $ttlAt): RestoreStatusByUserIdRequest {
		$this->ttlAt = $ttlAt;
		return $this;
	}
    /** @return string|null Time offset token */
	public function getTimeOffsetToken(): ?string {
		return $this->timeOffsetToken;
	}
    /** @param string|null $timeOffsetToken Time offset token */
	public function setTimeOffsetToken(?string $timeOffsetToken) {
		$this->timeOffsetToken = $timeOffsetToken;
	}
    /**
     * @param string|null $timeOffsetToken Time offset token
     * @return RestoreStatusByUserIdRequest
     */
	public function withTimeOffsetToken(?string $timeOffsetToken): RestoreStatusByUserIdRequest {
		$this->timeOffsetToken = $timeOffsetToken;
		return $this;
	}

	public function getDuplicationAvoider(): ?string {
		return $this->duplicationAvoider;
	}

	public function setDuplicationAvoider(?string $duplicationAvoider) {
		$this->duplicationAvoider = $duplicationAvoider;
	}

	public function withDuplicationAvoider(?string $duplicationAvoider): RestoreStatusByUserIdRequest {
		$this->duplicationAvoider = $duplicationAvoider;
		return $this;
	}

    public static function fromJson(?array $data): ?RestoreStatusByUserIdRequest {
        if ($data === null) {
            return null;
        }
        return (new RestoreStatusByUserIdRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withStatus(array_key_exists('status', $data) && $data['status'] !== null ? Status::fromJson($data['status']) : null)
            ->withTtlAt(array_key_exists('ttlAt', $data) && $data['ttlAt'] !== null ? $data['ttlAt'] : null)
            ->withTimeOffsetToken(array_key_exists('timeOffsetToken', $data) && $data['timeOffsetToken'] !== null ? $data['timeOffsetToken'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "userId" => $this->getUserId(),
            "status" => $this->getStatus() !== null ? $this->getStatus()->toJson() : null,
            "ttlAt" => $this->getTtlAt(),
            "timeOffsetToken" => $this->getTimeOffsetToken(),
        );
    }
}