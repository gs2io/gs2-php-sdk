<?php
/*
 * Copyright 2016-2018 Game Server Services, Inc. or its affiliates. All Rights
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

namespace Gs2\Core\Exception;

use Gs2\Core\Model\RequestError;

/**
 * A request stopped by a GS2-Version maintenance (status 426 whose detail is
 * "version.maintenance.<name>.error.maintenance"). It is an UpgradeRequiredException, so code that handles that
 * keeps working: go back to the title and run the version check again, whose result carries the running maintenances.
 *
 * @author Game Server Services, inc. <contact@gs2.io>
 * @copyright Game Server Services, Inc.
 *
 */
class MaintenanceException extends UpgradeRequiredException {
}
