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

namespace Gs2\Enhance\Request;

use Gs2\Core\Control\Gs2BasicRequest;
use Gs2\Enhance\Model\Progress;

/**
 * Request for restoreProgressByUserId: Restore a deleted enhancement progress by User ID
 *
 * @see https://docs.gs2.io/api_reference/enhance/sdk/#restoreprogressbyuserid
 */
class RestoreProgressByUserIdRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string User ID */
    private $userId;
    /** @var Progress Progress information to restore (the progress as it was before it was deleted) */
    private $progress;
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
     * @return RestoreProgressByUserIdRequest
     */
	public function withNamespaceName(?string $namespaceName): RestoreProgressByUserIdRequest {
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
     * @return RestoreProgressByUserIdRequest
     */
	public function withUserId(?string $userId): RestoreProgressByUserIdRequest {
		$this->userId = $userId;
		return $this;
	}
    /** @return Progress|null Progress information to restore (the progress as it was before it was deleted) */
	public function getProgress(): ?Progress {
		return $this->progress;
	}
    /** @param Progress|null $progress Progress information to restore (the progress as it was before it was deleted) */
	public function setProgress(?Progress $progress) {
		$this->progress = $progress;
	}
    /**
     * @param Progress|null $progress Progress information to restore (the progress as it was before it was deleted)
     * @return RestoreProgressByUserIdRequest
     */
	public function withProgress(?Progress $progress): RestoreProgressByUserIdRequest {
		$this->progress = $progress;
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
     * @return RestoreProgressByUserIdRequest
     */
	public function withTimeOffsetToken(?string $timeOffsetToken): RestoreProgressByUserIdRequest {
		$this->timeOffsetToken = $timeOffsetToken;
		return $this;
	}

	public function getDuplicationAvoider(): ?string {
		return $this->duplicationAvoider;
	}

	public function setDuplicationAvoider(?string $duplicationAvoider) {
		$this->duplicationAvoider = $duplicationAvoider;
	}

	public function withDuplicationAvoider(?string $duplicationAvoider): RestoreProgressByUserIdRequest {
		$this->duplicationAvoider = $duplicationAvoider;
		return $this;
	}

    public static function fromJson(?array $data): ?RestoreProgressByUserIdRequest {
        if ($data === null) {
            return null;
        }
        return (new RestoreProgressByUserIdRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withProgress(array_key_exists('progress', $data) && $data['progress'] !== null ? Progress::fromJson($data['progress']) : null)
            ->withTimeOffsetToken(array_key_exists('timeOffsetToken', $data) && $data['timeOffsetToken'] !== null ? $data['timeOffsetToken'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "userId" => $this->getUserId(),
            "progress" => $this->getProgress() !== null ? $this->getProgress()->toJson() : null,
            "timeOffsetToken" => $this->getTimeOffsetToken(),
        );
    }
}