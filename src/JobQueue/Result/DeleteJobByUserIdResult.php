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

namespace Gs2\JobQueue\Result;

use Gs2\Core\Model\IResult;
use Gs2\JobQueue\Model\Job;
use Gs2\JobQueue\Model\AcquireAction;

/**
 * Result of deleteJobByUserId: Delete a job by User ID
 *
 * @see https://docs.gs2.io/api_reference/job_queue/sdk/#deletejobbyuserid
 */
class DeleteJobByUserIdResult implements IResult {
    /** @var Job Job deleted */
    private $item;
    /** @var array Acquire actions that revert this deletion (puts the job back at the end of the queue with the same name). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return Job|null Job deleted */
	public function getItem(): ?Job {
		return $this->item;
	}

    /** @param Job|null $item Job deleted */
	public function setItem(?Job $item) {
		$this->item = $item;
	}

    /**
     * @param Job|null $item Job deleted
     * @return DeleteJobByUserIdResult
     */
	public function withItem(?Job $item): DeleteJobByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this deletion (puts the job back at the end of the queue with the same name). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this deletion (puts the job back at the end of the queue with the same name). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this deletion (puts the job back at the end of the queue with the same name). Set only when the user ID is specified
     * @return DeleteJobByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): DeleteJobByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?DeleteJobByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new DeleteJobByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Job::fromJson($data['item']) : null)
            ->withRevertAcquireActions(!array_key_exists('revertAcquireActions', $data) || $data['revertAcquireActions'] === null ? null : array_map(
                function ($item) {
                    return AcquireAction::fromJson($item);
                },
                $data['revertAcquireActions']
            ));
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
            "revertAcquireActions" => $this->getRevertAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRevertAcquireActions()
            ),
        );
    }
}